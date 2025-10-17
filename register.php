<?php
include 'db.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // --- Collect Company Information ---
    $company = $_POST['company_name'];
    $date_reg = $_POST['date_of_registration'];
    $contact_person = $_POST['contact_person'];
    $services = $_POST['services'];
    $address = $_POST['address'];
    $phone = $_POST['phone_number'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // --- Check if Email Exists ---
    $stmt = $conn->prepare("SELECT id FROM clients WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $message = "Email already registered!";
    } else {
        // --- Insert Company Info ---
        $stmt = $conn->prepare("INSERT INTO clients (company_name, date_of_registration, contact_person, services, address, phone_number, email, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $company, $date_reg, $contact_person, $services, $address, $phone, $email, $password);
        
        if ($stmt->execute()) {
            $client_id = $stmt->insert_id;

            // --- Handle Document Uploads ---
            $allowed_types = ['application/pdf', 'image/jpeg', 'image/png'];
            $upload_dir = "uploads/";

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $documents = [
                "memorandum",
                "board_resolution",
                "business_license"
            ];

            foreach ($documents as $doc_field) {
                if (!empty($_FILES[$doc_field]['name'])) {
                    $file_name = basename($_FILES[$doc_field]['name']);
                    $file_tmp = $_FILES[$doc_field]['tmp_name'];
                    $file_type = $_FILES[$doc_field]['type'];

                    if (in_array($file_type, $allowed_types)) {
                        $target_file = $upload_dir . time() . "_" . $file_name;
                        if (move_uploaded_file($file_tmp, $target_file)) {
                            $stmt_doc = $conn->prepare("INSERT INTO client_documents (client_id, document_name, document_path) VALUES (?, ?, ?)");
                            $stmt_doc->bind_param("iss", $client_id, $doc_field, $target_file);
                            $stmt_doc->execute();
                        }
                    }
                }
            }

            $message = "✅ Registration successful! <a href='login.php'>Login here</a>";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Corporate Registration - Wina Waste Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: green; }
        form { width: 500px; }
        fieldset { margin-bottom: 20px; padding: 15px; }
        legend { font-weight: bold; color: #333; }
        label { display: block; margin-top: 10px; }
        input, textarea, select { width: 100%; padding: 8px; margin-top: 5px; }
        button { background-color: green; color: white; padding: 10px 15px; border: none; cursor: pointer; }
        button:hover { background-color: darkgreen; }
    </style>
</head>
<body>

<h2>Corporate Client Registration</h2>

<form method="POST" action="register.php" enctype="multipart/form-data">

    <!-- Company Information Section -->
    <fieldset>
        <legend>🏢 Company Information</legend>

        <label>Company Name:</label>
        <input type="text" name="company_name" required>

        <label>Date of Registration:</label>
        <input type="date" name="date_of_registration" required>

        <label>Contact Person Name:</label>
        <input type="text" name="contact_person" required>

        <label>Services Provided:</label>
        <textarea name="services" required></textarea>

        <label>Company Address:</label>
        <textarea name="address" required></textarea>

        <label>Office Phone Number:</label>
        <input type="text" name="phone_number" required>

        <label>Email Address:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>
    </fieldset>

    <!-- Required Documents Section -->
    <fieldset>
        <legend>📎 Required Documents for Verification</legend>
        <p>Please upload the following documents (PDF, JPG, or PNG):</p>

        <label>Memorandum of Association:</label>
        <input type="file" name="memorandum" required>

        <label>Board Resolution:</label>
        <input type="file" name="board_resolution" required>

        <label>Business License:</label>
        <input type="file" name="business_license" required>
    </fieldset>

    <button type="submit">Register Company</button>
</form>

<p><?php echo $message; ?></p>
<a href="login.php">Already have an account? Login</a>

</body>
</html>

<?php
session_start();
require_once "db.php";

// Only accessible by logged-in corporate client
if (!isset($_SESSION['client_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch corporate clients for the dropdown
$clients_result = $conn->query("SELECT id, company_name FROM clients");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $client_id = $_POST['client_id']; // Selected service provider
    $name = $_POST['customer_name'];
    $email = $_POST['customer_email'];
    $phone = $_POST['customer_phone'];
    $address = $_POST['customer_address'];
    $category = $_POST['category'];
    $service_type = $_POST['service_type'];
    $subscription_plan = $_POST['subscription_plan'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO client_customers (client_id, customer_name, customer_email, customer_phone, address, category, service_type, subscription_plan, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssssss", $client_id, $name, $email, $phone, $address, $category, $service_type, $subscription_plan, $password);

    if($stmt->execute()) {
        $success = "Customer registered successfully!";
    } else {
        $error = "Failed to register customer: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Customer</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Register Customer</h4>
        </div>
        <div class="card-body">
            <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
            <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Service Provider (Choose Corporate Client)</label>
                    <select name="client_id" class="form-select" required>
                        <option value="" selected disabled>Select Service Provider</option>
                        <?php while($row = $clients_result->fetch_assoc()): ?>
                            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['company_name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Customer Name</label>
                    <input type="text" name="customer_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="customer_email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="customer_phone" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="customer_address" class="form-control" rows="2"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select" required>
                        <option value="" selected disabled>Select Category</option>
                        <option value="Office">Office</option>
                        <option value="Hotel">Hotel</option>
                        <option value="Restaurant">Restaurant</option>
                        <option value="Home">Home</option>
                        <option value="Industrial area">Industrial area</option>
                        <option value="Beach">Beach</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Service Type</label>
                    <select name="service_type" class="form-select" required>
                        <option value="" selected disabled>Select Service Type</option>
                        <option value="Food waste">Food waste</option>
                        <option value="Plastic waste">Plastic waste</option>
                        <option value="Solid waste">Solid waste</option>
                        <option value="Electronic waste">Electronic waste</option>
                        <option value="Mixed waste">Mixed waste</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Subscription Plan</label>
                    <select name="subscription_plan" class="form-select" required>
                        <option value="" selected disabled>Select Subscription Plan</option>
                        <option value="Daily">Daily</option>
                        <option value="Weekly">Weekly</option>
                        <option value="Biweekly">Biweekly</option>
                        <option value="Monthly">Monthly</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password (optional for customer login)</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary w-100">Register Customer</button>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



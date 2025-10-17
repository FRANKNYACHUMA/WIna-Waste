<?php
session_start();
include 'db.php';

// Check if client is logged in
if(!isset($_SESSION['client_id'])){
    header("Location: login.php");
    exit();
}

$client_id = $_SESSION['client_id'];
$msg = "";

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['customer_name']);
    $email = trim($_POST['email']);
    $contact = trim($_POST['contact']);
    $address = trim($_POST['address']);
    $service_type = $_POST['service_type'];
    $password_plain = $_POST['password'];

    // Hash the password
    $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);

    // Insert customer into database
    $stmt = $conn->prepare("INSERT INTO client_customers (client_id, customer_name, email, password, contact, address, service_type) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $client_id, $name, $email, $password_hashed, $contact, $address, $service_type);

    if($stmt->execute()){
        $msg = "✅ Customer registered successfully!";
    } else {
        $msg = "❌ Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register Customer - Wina Portal</title>
<style>
    body { font-family: Arial, sans-serif; background:#f2f2f2; padding:20px; }
    form { background:#fff; padding:20px; border-radius:5px; max-width:500px; margin:auto; }
    input, select { width:100%; padding:10px; margin:5px 0 15px 0; border:1px solid #ccc; border-radius:4px; }
    button { padding:10px 15px; background:#28a745; color:#fff; border:none; border-radius:4px; cursor:pointer; }
    button:hover { background:#218838; }
    p { font-weight:bold; }
</style>
</head>
<body>

<h2 style="text-align:center;">Register New Customer</h2>

<?php if($msg) echo "<p style='text-align:center;'>$msg</p>"; ?>

<form method="POST" action="">
    <label>Customer Name:</label>
    <input type="text" name="customer_name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Contact Number:</label>
    <input type="text" name="contact" required>

    <label>Address:</label>
    <input type="text" name="address" required>

    <label>Service Type:</label>
    <select name="service_type" required>
        <option value="Organic">Organic Waste</option>
        <option value="Recyclable">Recyclable Waste</option>
        <option value="Hazardous">Hazardous Waste</option>
    </select>

    <label>Temporary Password:</label>
    <input type="text" name="password" required>

    <button type="submit">Register Customer</button>
</form>

</body>
</html>

<?php
session_start();
include 'db.php'; // database connection

// Make sure client is logged in
if(!isset($_SESSION['client_id'])){
    header("Location: index.php");
    exit;
}

// Fetch client info for display
$client_id = $_SESSION['client_id'];

// Handle form submission
if(isset($_POST['submit'])){
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $customer_email = mysqli_real_escape_string($conn, $_POST['customer_email']);
    $customer_phone = mysqli_real_escape_string($conn, $_POST['customer_phone']);
    $plan_type = $_POST['plan_type']; // One-time, Monthly, Annual
    $client_type = $_POST['client_type']; // Home, Business
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0; // optional if needed

    // Pricing logic
    $prices = [
        'One-time' => ['Home'=>5000, 'Business'=>100000],
        'Monthly' => ['Home'=>25000, 'Business'=>50000],
        'Annual' => ['Home'=>25000, 'Business'=>50000] // annual discount applied below
    ];

    $base_price = $prices[$plan_type][$client_type];
    if($plan_type === 'Annual'){
        $base_price = $base_price * 12 * 0.8; // 20% discount
    }

    // Insert customer if not exists
    $stmt = $conn->prepare("INSERT INTO client_customers (client_id, name, email, phone) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $client_id, $customer_name, $customer_email, $customer_phone);
    $stmt->execute();
    $customer_id = $stmt->insert_id;
    $stmt->close();

    // Insert service request
    $stmt2 = $conn->prepare("INSERT INTO service_requests (client_id, customer_id, plan_type, client_type, quantity, price, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $status = "Pending";
    $stmt2->bind_param("iissids", $client_id, $customer_id, $plan_type, $client_type, $quantity, $base_price, $status);
    $stmt2->execute();
    $stmt2->close();

    $success = "Service request submitted successfully! Total Price: ".number_format($base_price)." TSh";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Service Request</title>
</head>
<body>
<h2>New Service Request</h2>

<?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>

<form method="POST" action="">
    <label>Customer Name:</label><br>
    <input type="text" name="customer_name" required><br><br>

    <label>Customer Email:</label><br>
    <input type="email" name="customer_email" required><br><br>

    <label>Customer Phone:</label><br>
    <input type="text" name="customer_phone" required><br><br>

    <label>Plan Type:</label><br>
    <select name="plan_type" required>
        <option value="One-time">One-time</option>
        <option value="Monthly">Monthly</option>
        <option value="Annual">Annual</option>
    </select><br><br>

    <label>Client Type:</label><br>
    <select name="client_type" required>
        <option value="Home">Home</option>
        <option value="Business">Business/Industry</option>
    </select><br><br>

    <label>Quantity (kg, optional):</label><br>
    <input type="number" name="quantity" min="0"><br><br>

    <button type="submit" name="submit">Submit Request</button>
</form>

</body>
</html>



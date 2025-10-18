<?php
session_start();
require_once "db.php";

// Customer must be logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

// Urgent rates per service type
$rates = [
    'Food waste' => 500,
    'Plastic waste' => 700,
    'Solid waste' => 400,
    'Electronic waste' => 1000,
    'Mixed waste' => 600
];

$urgency_surcharge = 0.2; // 20% extra for urgent collection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_SESSION['customer_id'];
    $service_type = $_POST['service_type'];
    $quantity = $_POST['quantity_kg'];
    $instructions = $_POST['instructions'];

    // Get client_id of this customer
    $stmt = $conn->prepare("SELECT client_id FROM client_customers WHERE id=?");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $client_id = $res['client_id'];

    // Calculate urgent price
    $price = $quantity * $rates[$service_type] * (1 + $urgency_surcharge);

    // Insert urgent request
    $stmt2 = $conn->prepare("INSERT INTO urgent_requests (customer_id, client_id, service_type, quantity_kg, price, instructions) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt2->bind_param("iisdss", $customer_id, $client_id, $service_type, $quantity, $price, $instructions);
    if($stmt2->execute()){
        $success = "Urgent request submitted successfully!";
    } else {
        $error = "Failed to submit urgent request.";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Urgent Waste Request</title></head>
<body>
<h2>Urgent Waste Request</h2>
<?php if(isset($success)) echo "<p style='color:green'>$success</p>"; ?>
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="post">
    <label>Service Type:</label>
    <select name="service_type" required>
        <option>Food waste</option>
        <option>Plastic waste</option>
        <option>Solid waste</option>
        <option>Electronic waste</option>
        <option>Mixed waste</option>
    </select><br>

    <label>Quantity (kg):</label>
    <input type="number" name="quantity_kg" step="0.01" required><br>

    <label>Instructions:</label>
    <textarea name="instructions"></textarea><br>

    <button type="submit">Submit Urgent Request</button>
</form>
</body>
</html>

<?php
session_start();
include 'db.php';

// Ensure customer is logged in
if(!isset($_SESSION['customer_id'])){
    header("Location: customer-login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];
$client_id = $_SESSION['client_id'];
$customer_name = $_SESSION['customer_name'];
$msg = "";

// Handle new service request submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $service_type = $_POST['service_type'];
    $quantity_kg = $_POST['quantity_kg'];

    $stmt = $conn->prepare("INSERT INTO service_requests (client_id, customer_id, service_type, quantity_kg, status) VALUES (?, ?, ?, ?, 'Pending')");
    $stmt->bind_param("iisi", $client_id, $customer_id, $service_type, $quantity_kg);

    if($stmt->execute()){
        $msg = "✅ Service request submitted!";
    } else {
        $msg = "❌ Error: " . $stmt->error;
    }
}

// Fetch previous requests
$requests = [];
$stmt = $conn->prepare("SELECT * FROM service_requests WHERE customer_id=? ORDER BY requested_at DESC");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$res = $stmt->get_result();
while($row = $res->fetch_assoc()){
    $requests[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Customer Dashboard - Wina Portal</title>
<style>
    body { font-family: Arial, sans-serif; background:#f2f2f2; padding:20px; }
    form { background:#fff; padding:20px; border-radius:5px; max-width:500px; margin-bottom:30px; }
    input, select { width:100%; padding:10px; margin:5px 0 15px 0; border:1px solid #ccc; border-radius:4px; }
    button { padding:10px 15px; background:#28a745; color:#fff; border:none; border-radius:4px; cursor:pointer; }
    button:hover { background:#218838; }
    table { width:100%; border-collapse: collapse; margin-top:20px; }
    th, td { border:1px solid #ccc; padding:10px; text-align:left; }
    th { background:#007bff; color:#fff; }
    p { font-weight:bold; }
</style>
</head>
<body>

<h2>Welcome, <?php echo htmlspecialchars($customer_name); ?>!</h2>

<?php if($msg) echo "<p>$msg</p>"; ?>

<h3>Submit New Waste Collection Request</h3>
<form method="POST" action="">
    <label>Service Type:</label>
    <select name="service_type" required>
        <option value="Organic">Organic Waste</option>
        <option value="Recyclable">Recyclable Waste</option>
        <option value="Hazardous">Hazardous Waste</option>
    </select>

    <label>Quantity (kg):</label>
    <input type="number" name="quantity_kg" min="1" required>

    <button type="submit">Request Collection</button>
</form>

<h3>My Previous Requests</h3>
<table>
<tr>
    <th>Date</th>
    <th>Service Type</th>
    <th>Quantity (kg)</th>
    <th>Status</th>
</tr>
<?php foreach($requests as $r): ?>
<tr>
    <td><?php echo $r['requested_at']; ?></td>
    <td><?php echo htmlspecialchars($r['service_type']); ?></td>
    <td><?php echo $r['quantity_kg']; ?></td>
    <td><?php echo $r['status']; ?></td>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>

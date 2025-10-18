<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "db.php";

<?php
session_start();
require_once "db_connection.php";

if (!isset($_SESSION['customer_id'])) {
    header("Location: login-customer.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];
$customer_name = $_SESSION['customer_name'];
$service_provider = $_SESSION['service_provider'];

// Fetch customer details
$stmt = $conn->prepare("SELECT customer_email, category, service_type, subscription_plan FROM client_customers WHERE id = ?");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$stmt->bind_result($email, $category, $service_type, $plan);
$stmt->fetch();
$stmt->close();

// Example pricing rates
$rates = [
    'Food waste' => 500,
    'Plastic waste' => 700,
    'Solid waste' => 400,
    'Electronic waste' => 1000,
    'Mixed waste' => 600
];
$rate = $rates[$service_type] ?? 0;
$urgency_surcharge = 0.20;

// Fetch customer collection history
$history_query = $conn->prepare("SELECT collection_date, quantity, service_type, total_price, status FROM collections WHERE customer_id = ? ORDER BY collection_date DESC");
$history_query->bind_param("i", $customer_id);
$history_query->execute();
$history_result = $history_query->get_result();

// Fetch stats
$stats_query = $conn->prepare("SELECT 
    COUNT(*) AS total_collections,
    SUM(quantity) AS total_quantity,
    SUM(total_price) AS total_spent
    FROM collections WHERE customer_id = ?");
$stats_query->bind_param("i", $customer_id);
$stats_query->execute();
$stats_query->bind_result($total_collections, $total_quantity, $total_spent);
$stats_query->fetch();
$stats_query->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($customer_name) ?> | Dashboard</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        margin: 0;
        background: #f3f6fb;
        color: #333;
    }
    header {
        background: linear-gradient(135deg, #0077b6, #00b894);
        color: white;
        padding: 25px 40px;
        text-align: center;
        border-bottom-left-radius: 20px;
        border-bottom-right-radius: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    header h1 {
        margin: 0;
        font-size: 28px;
    }
    .container {
        max-width: 1100px;
        margin: 40px auto;
        background: #fff;
        padding: 35px;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }
    h2 {
        color: #0077b6;
        border-left: 4px solid #00b894;
        padding-left: 10px;
    }
    .stats {
        display: flex;
        justify-content: space-around;
        margin: 25px 0;
    }
    .stat-box {
        background: #f8faff;
        border: 1px solid #e0e6f0;
        padding: 15px 20px;
        border-radius: 12px;
        width: 30%;
        text-align: center;
    }
    .stat-box h3 {
        color: #00b894;
        margin: 5px 0;
        font-size: 24px;
    }
    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-top: 25px;
    }
    .info-card {
        background: #f9fbff;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #e0e6f0;
    }
    .info-card h3 {
        margin: 0 0 10px;
        font-size: 18px;
        color: #0077b6;
    }
    .urgent-btn {
        display: block;
        width: 100%;
        background: #E53935;
        color: white;
        text-align: center;
        padding: 14px;
        font-size: 16px;
        border: none;
        border-radius: 10px;
        margin-top: 30px;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    .urgent-btn:hover {
        background: #C62828;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 25px;
    }
    table th, table td {
        padding: 12px;
        border-bottom: 1px solid #e0e6f0;
        text-align: center;
    }
    table th {
        background: #0077b6;
        color: white;
    }
    table tr:hover {
        background: #f1f9ff;
    }
    footer {
        text-align: center;
        padding: 15px;
        margin-top: 30px;
        color: #777;
        font-size: 13px;
    }
    input[type="number"] {
        width: 100%;
        padding: 10px;
        margin-top: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
    }
</style>
</head>
<body>

<header>
    <h1>Welcome, <?= htmlspecialchars($customer_name) ?> 👋</h1>
    <p>Service Provider: <strong><?= htmlspecialchars($service_provider) ?></strong></p>
</header>

<div class="container">
    <h2>Overview</h2>
    <div class="stats">
        <div class="stat-box">
            <p>Total Collections</p>
            <h3><?= $total_collections ?: 0 ?></h3>
        </div>
        <div class="stat-box">
            <p>Total Waste (kg)</p>
            <h3><?= $total_quantity ?: 0 ?></h3>
        </div>
        <div class="stat-box">
            <p>Total Spent (TSh)</p>
            <h3><?= number_format($total_spent ?: 0) ?></h3>
        </div>
    </div>

    <h2>Your Profile Details</h2>
    <div class="info-grid">
        <div class="info-card"><h3>Email</h3><p><?= htmlspecialchars($email) ?></p></div>
        <div class="info-card"><h3>Category</h3><p><?= htmlspecialchars($category) ?></p></div>
        <div class="info-card"><h3>Service Type</h3><p><?= htmlspecialchars($service_type) ?></p></div>
        <div class="info-card"><h3>Subscription Plan</h3><p><?= htmlspecialchars($plan) ?></p></div>
    </div>

    <h2>Request Urgent Collection</h2>
    <div class="info-card">
        <form method="POST" action="">
            <label>Enter Waste Quantity (kg):</label>
            <input type="number" name="quantity" min="1" required>
            <button type="submit" class="urgent-btn">Calculate Urgent Collection Price</button>
        </form>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quantity'])) {
            $quantity = floatval($_POST['quantity']);
            $urgent_price = $quantity * $rate * (1 + $urgency_surcharge);
            echo "<p style='margin-top:15px;font-weight:bold;color:#00b894'>
                    Estimated Urgent Price: " . number_format($urgent_price, 0) . " TSh
                  </p>";
        }
        ?>
    </div>

    <h2>Collection History</h2>
    <table>
        <tr>
            <th>Date</th>
            <th>Service Type</th>
            <th>Quantity (kg)</th>
            <th>Total Price (TSh)</th>
            <th>Status</th>
        </tr>
        <?php if ($history_result->num_rows > 0): ?>
            <?php while ($row = $history_result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['collection_date']) ?></td>
                    <td><?= htmlspecialchars($row['service_type']) ?></td>
                    <td><?= htmlspecialchars($row['quantity']) ?></td>
                    <td><?= number_format($row['total_price']) ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">No collection records found.</td></tr>
        <?php endif; ?>
    </table>
</div>

<footer>
    &copy; <?= date('Y') ?> Wina Waste Solutions | Customer Dashboard
</footer>

</body>
</html>


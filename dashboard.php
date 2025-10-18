<?php
session_start();
include 'db.php';
if(!isset($_SESSION['client_id'])){ header("Location: login.php"); exit(); }
$client_id = $_SESSION['client_id'];
$client_name = isset($_SESSION['client_name']) ? $_SESSION['client_name'] : "Corporate Client";

// Fetch client logo
$stmt = $conn->prepare("SELECT logo_path FROM clients WHERE id=?");
$stmt->bind_param("i", $client_id);
$stmt->execute();
$res = $stmt->get_result();
$client = $res->fetch_assoc();
$logo = !empty($client['logo_path']) ? $client['logo_path'] : "default-logo.png";

// KPI Data
$total_customers = $conn->query("SELECT COUNT(*) as total FROM client_customers WHERE client_id=$client_id")->fetch_assoc()['total'];
$total_waste = $conn->query("SELECT SUM(quantity_kg) as total FROM service_requests WHERE client_id=$client_id AND status='Completed'")->fetch_assoc()['total'] ?? 0;
$status_counts = $conn->query("SELECT status, COUNT(*) as count FROM service_requests WHERE client_id=$client_id GROUP BY status")->fetch_all(MYSQLI_ASSOC);
$service_types = $conn->query("SELECT service_type, COUNT(*) as count FROM service_requests WHERE client_id=$client_id GROUP BY service_type")->fetch_all(MYSQLI_ASSOC);

// Recent Requests (latest 5)
$recent_requests = $conn->query("SELECT sr.*, cc.customer_name FROM service_requests sr 
    JOIN client_customers cc ON sr.customer_id = cc.id 
    WHERE sr.client_id=$client_id ORDER BY sr.requested_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

// Recent Customers (latest 5)
$recent_customers = $conn->query("SELECT * FROM client_customers WHERE client_id=$client_id ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Wina Portal Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body{margin:0;font-family:Arial,sans-serif;background:#f4f4f4;}
.sidebar{width:220px;background:#007bff;height:100vh;position:fixed;color:#fff;padding-top:20px;}
.sidebar a{display:block;color:#fff;padding:12px 20px;text-decoration:none;margin-bottom:5px;}
.sidebar a:hover{background:#0056b3;}
.topbar{margin-left:220px;background:#fff;height:60px;line-height:60px;padding:0 20px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 1px 5px rgba(0,0,0,0.1);}
.content{margin-left:220px;padding:20px;}
.kpi-container{display:flex;gap:20px;margin-bottom:20px;}
.kpi-box{background:#fff;padding:20px;flex:1;border-radius:8px;box-shadow:0 1px 5px rgba(0,0,0,0.1);text-align:center;}
table{width:100%;border-collapse:collapse;margin-bottom:20px;}
th, td{border:1px solid #ccc;padding:10px;text-align:left;}
th{background:#007bff;color:#fff;}
.profile img{width:40px;height:40px;border-radius:50%;}
h2,h3{color:#333;}
</style>
</head>
<body>

<div class="sidebar">
    <div style="text-align:center; margin-bottom:20px;">
        <img src="<?php echo $logo; ?>" alt="Logo" style="max-width:150px; max-height:80px;">
    </div>
    <a href="dashboard.php">Dashboard</a>
    <a href="register_customer.php">Customers</a>
    <a href="service_requests.php">Service Requests</a>
    <a href="finance.php">Finance</a>
    <a href="reports.php">Reports</a>
    <a href="profile.php">Profile</a>
    <a href="logout.php">Logout</a>
</div>

<div class="topbar">
    <div>Welcome, <?php echo htmlspecialchars($client_name); ?></div>
    <div class="profile">
        <img src="<?php echo $logo; ?>" alt="Logo">
    </div>
</div>

<div class="content">
    <h2>Dashboard Overview</h2>

    <!-- KPI Boxes -->
    <div class="kpi-container">
        <div class="kpi-box"><h3>Total Customers</h3><p><?php echo $total_customers; ?></p></div>
        <div class="kpi-box"><h3>Total Waste Collected (kg)</h3><p><?php echo $total_waste; ?></p></div>
        <div class="kpi-box"><h3>Pending Requests</h3><p><?php foreach($status_counts as $s){ if($s['status']=='Pending'){echo $s['count']; break;} } ?></p></div>
        <div class="kpi-box"><h3>In Progress</h3><p><?php foreach($status_counts as $s){ if($s['status']=='In Progress'){echo $s['count']; break;} } ?></p></div>
        <div class="kpi-box"><h3>Completed Requests</h3><p><?php foreach($status_counts as $s){ if($s['status']=='Completed'){echo $s['count']; break;} } ?></p></div>
    </div>

    <!-- Charts -->
    <div style="display:flex; gap:40px; flex-wrap:wrap;">
        <div style="flex:1; min-width:300px;">
            <h3>Service Type Allocation</h3>
            <canvas id="serviceChart"></canvas>
        </div>
        <div style="flex:1; min-width:300px;">
            <h3>Waste Collection Over Time</h3>
            <canvas id="lineChart"></canvas>
        </div>
    </div>

    <!-- Recent Requests Table -->
    <h3>Recent Service Requests</h3>
    <?php if(count($recent_requests)==0): ?><p>No recent requests.</p>
    <?php else: ?>
    <table>
        <tr><th>Customer</th><th>Date</th><th>Service Type</th><th>Quantity (kg)</th><th>Status</th></tr>
        <?php foreach($recent_requests as $r): ?>
        <tr>
            <td><?php echo htmlspecialchars($r['customer_name']); ?></td>
            <td><?php echo $r['requested_at']; ?></td>
            <td><?php echo htmlspecialchars($r['service_type']); ?></td>
            <td><?php echo $r['quantity_kg']; ?></td>
            <td><?php echo $r['status']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>

    <!-- Recent Customers Table -->
    <h3>Recent Customers</h3>
    <?php if(count($recent_customers)==0): ?><p>No recent customers.</p>
    <?php else: ?>
    <table>
        <tr><th>Name</th><th>Email</th><th>phone</th><th>Service Type</th></tr>
        <?php foreach($recent_customers as $c): ?>
        <tr>
            <td><?php echo htmlspecialchars($c['customer_name']); ?></td>
            <td><?php echo htmlspecialchars($c['customer_email']); ?></td>
            <td><?php echo htmlspecialchars($c['customer_phone']); ?></td>
            <td><?php echo htmlspecialchars($c['service_type']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</div>

<script>
// Service Type Pie Chart
const serviceCtx = document.getElementById('serviceChart').getContext('2d');
const serviceChart = new Chart(serviceCtx, {
    type: 'pie',
    data: {
        labels: [<?php foreach($service_types as $st){echo "'".$st['service_type']."',";} ?>],
        datasets: [{
            label: 'Service Type Allocation',
            data: [<?php foreach($service_types as $st){echo $st['count'].",";} ?>],
            backgroundColor: ['#007bff','#28a745','#ffc107','#dc3545','#17a2b8','#6f42c1','#fd7e14']
        }]
    }
});

// Waste Collection Line Chart
// Prepare monthly totals
<?php
$monthly_data = [];
$res = $conn->query("SELECT DATE_FORMAT(requested_at,'%Y-%m') as month, SUM(quantity_kg) as total 
    FROM service_requests WHERE client_id=$client_id AND status='Completed' 
    GROUP BY month ORDER BY month ASC");
while($row = $res->fetch_assoc()){
    $monthly_data[$row['month']] = $row['total'];
}
$months = array_keys($monthly_data);
$totals = array_values($monthly_data);
?>
const lineCtx = document.getElementById('lineChart').getContext('2d');
const lineChart = new Chart(lineCtx, {
    type: 'line',
    data: {
        labels: [<?php foreach($months as $m){echo "'$m',";} ?>],
        datasets: [{
            label: 'Waste Collected (kg)',
            data: [<?php foreach($totals as $t){echo $t.",";} ?>],
            fill:false,
            borderColor:'#007bff',
            tension:0.2
        }]
    }
});
</script>

</body>
</html>


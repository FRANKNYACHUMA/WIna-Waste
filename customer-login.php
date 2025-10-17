<?php
session_start();
include 'db.php';

$msg = "";

// Handle login submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Fetch customer from database
    $stmt = $conn->prepare("SELECT * FROM client_customers WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $customer = $result->fetch_assoc();

    if($customer && password_verify($password, $customer['password'])){
        // Login successful
        $_SESSION['customer_id'] = $customer['id'];
        $_SESSION['client_id'] = $customer['client_id']; // link to corporate client
        $_SESSION['customer_name'] = $customer['customer_name'];
        header("Location: customer-dashboard.php");
        exit();
    } else {
        $msg = "❌ Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Customer Login - Wina Portal</title>
<style>
    body { font-family: Arial, sans-serif; background:#f2f2f2; padding:20px; }
    form { background:#fff; padding:20px; border-radius:5px; max-width:400px; margin:auto; }
    input { width:100%; padding:10px; margin:10px 0; border:1px solid #ccc; border-radius:4px; }
    button { padding:10px 15px; background:#007bff; color:#fff; border:none; border-radius:4px; cursor:pointer; }
    button:hover { background:#0069d9; }
    p { font-weight:bold; text-align:center; }
</style>
</head>
<body>

<h2 style="text-align:center;">Customer Login</h2>

<?php if($msg) echo "<p>$msg</p>"; ?>

<form method="POST" action="">
    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
</form>

</body>
</html>

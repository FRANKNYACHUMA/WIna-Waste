<?php
session_start();
include 'db.php';
$message = "";

// When form submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fetch user data
    $stmt = $conn->prepare("SELECT id, company_name, password FROM clients WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $company_name, $hashed_password);
    $stmt->fetch();

    if ($stmt->num_rows > 0) {
        if (password_verify($password, $hashed_password)) {
            // Login successful
            $_SESSION['client_id'] = $id;
            $_SESSION['company_name'] = $company_name;

            header("Location: dashboard.php");
            exit();
        } else {
            $message = "❌ Incorrect password!";
        }
    } else {
        $message = "❌ No account found with that email.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Corporate Login - Wina Waste Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { width: 400px; }
        h2 { color: green; }
        label { display: block; margin-top: 10px; }
        input { width: 100%; padding: 8px; margin-top: 5px; }
        button { background-color: green; color: white; padding: 10px; border: none; cursor: pointer; margin-top: 15px; }
        button:hover { background-color: darkgreen; }
        .error { color: red; margin-top: 10px; }
    </style>
</head>
<body>

<h2>Corporate Client Login</h2>

<form method="POST" action="login.php">
    <label>Email Address:</label>
    <input type="email" name="email" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
</form>

<p class="error"><?php echo $message; ?></p>

<p>Don’t have an account? <a href="register.php">Register here</a></p>

</body>
</html>

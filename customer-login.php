<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once "db.php";

<?php
session_start();
include 'db_connection.php'; // Ensure correct connection file

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $service_provider = trim($_POST['service_provider']);

    if (empty($email) || empty($password) || empty($service_provider)) {
        $message = "Please fill all fields.";
    } else {
        $stmt = $conn->prepare("SELECT id, name, email, password, service_provider FROM customers WHERE email = ? AND service_provider = ?");
        $stmt->bind_param("ss", $email, $service_provider);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $name, $email, $hashed_password, $provider);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                $_SESSION['customer_id'] = $id;
                $_SESSION['customer_name'] = $name;
                $_SESSION['service_provider'] = $provider;

                header("Location: dashboard.php");
                exit();
            } else {
                $message = "Invalid password.";
            }
        } else {
            $message = "Account not found under this provider.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login | Wina Portal</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #1E88E5, #43A047);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }
        input, select {
            width: 100%;
            padding: 12px;
            margin: 10px 0 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            outline: none;
            font-size: 15px;
        }
        input:focus, select:focus {
            border-color: #1E88E5;
        }
        button {
            width: 100%;
            background: #1E88E5;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s ease;
        }
        button:hover {
            background: #1565C0;
        }
        .message {
            color: red;
            text-align: center;
            font-size: 14px;
        }
        .register-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }
        .register-link a {
            color: #1E88E5;
            text-decoration: none;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Customer Login</h2>
    <?php if (!empty($message)): ?>
        <p class="message"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <form action="" method="POST">
        <select name="service_provider" required>
            <option value="" disabled selected>Select your Service Provider</option>
            <option value="Wina Waste Solutions">Wina Waste Solutions</option>
            <option value="Sepesha Technologies">Sepesha Technologies</option>
            <option value="JACONEYA Building Company">JACONEYA Building Company</option>
            <option value="Mova Beauty">Mova Beauty</option>
        </select>

        <input type="email" name="email" placeholder="Enter your Email" required>
        <input type="password" name="password" placeholder="Enter your Password" required>
        <button type="submit">Login</button>
    </form>
    <div class="register-link">
        Don’t have an account? <a href="register-customer.php">Register here</a>
    </div>
</div>

</body>
</html>


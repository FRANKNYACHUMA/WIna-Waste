<?php
session_start();
require_once "db.php"; // Your database connection

// Check if corporate client is logged in
if (!isset($_SESSION['client_id'])) {
    header("Location: login.php");
    exit();
}

// Get corporate client ID from session
$client_id = $_SESSION['client_id'];

// Fetch client information
$stmt = $conn->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->bind_param("i", $client_id);
$stmt->execute();
$result = $stmt->get_result();
$client = $result->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - <?= htmlspecialchars($client['company_name']) ?></title>
    <link rel="stylesheet" href="style.css"> <!-- Optional CSS -->
</head>
<body>
    <div class="container">
        <header>
            <!-- Display company logo if uploaded -->
            <?php if (!empty($client['logo_path'])): ?>
                <img src="<?= htmlspecialchars($client['logo_path']) ?>" alt="Logo" width="150">
            <?php else: ?>
                <h2><?= htmlspecialchars($client['company_name']) ?></h2>
            <?php endif; ?>
        </header>

        <h3>Company Profile</h3>
        <table>
            <tr>
                <th>Company Name:</th>
                <td><?= htmlspecialchars($client['company_name']) ?></td>
            </tr>
            <tr>
                <th>Date of Registration:</th>
                <td><?= htmlspecialchars($client['date_of_registration']) ?></td>
            </tr>
            <tr>
                <th>Contact Person:</th>
                <td><?= htmlspecialchars($client['contact_person']) ?></td>
            </tr>
            <tr>
                <th>Services:</th>
                <td><?= htmlspecialchars($client['services']) ?></td>
            </tr>
            <tr>
                <th>Address:</th>
                <td><?= htmlspecialchars($client['address']) ?></td>
            </tr>
            <tr>
                <th>Phone Number:</th>
                <td><?= htmlspecialchars($client['phone_number']) ?></td>
            </tr>
        </table>

        <h3>Update Profile</h3>
        <form action="update_profile.php" method="post" enctype="multipart/form-data">
            <label>Company Name:</label>
            <input type="text" name="company_name" value="<?= htmlspecialchars($client['company_name']) ?>" required><br>

            <label>Contact Person:</label>
            <input type="text" name="contact_person" value="<?= htmlspecialchars($client['contact_person']) ?>" required><br>

            <label>Services:</label>
            <textarea name="services"><?= htmlspecialchars($client['services']) ?></textarea><br>

            <label>Address:</label>
            <textarea name="address"><?= htmlspecialchars($client['address']) ?></textarea><br>

            <label>Phone Number:</label>
            <input type="text" name="phone_number" value="<?= htmlspecialchars($client['phone_number']) ?>"><br>

            <label>Upload Logo:</label>
            <input type="file" name="logo"><br><br>

            <button type="submit">Update Profile</button>
        </form>
    </div>
</body>
</html>

<?php
// ================================================
// WINA Waste Management - Database Connection File
// ================================================

// ✅ Show all PHP errors (for development)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ✅ MariaDB connection settings
$servername = "localhost";
$username   = "root";                 // Default user
$password   = "Rivaldo21mara!!";      // Your MariaDB password
$dbname     = "wina_db";              // Your database name

// ✅ Connect to MariaDB server
$conn = new mysqli($servername, $username, $password);

// ✅ Check connection
if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}

// ✅ Create database if it doesn’t exist
$sql = "CREATE DATABASE IF NOT EXISTS `$dbname`";
if ($conn->query($sql) !== TRUE) {
    die("❌ Error creating database: " . $conn->error);
}

// ✅ Select the database
$conn->select_db($dbname);

// ✅ Create `clients` table if not exists
$sql_clients = "CREATE TABLE IF NOT EXISTS clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(255) NOT NULL,
    date_of_registration DATE,
    contact_person VARCHAR(255),
    services TEXT,
    address TEXT,
    phone_number VARCHAR(50),
    email VARCHAR(255) UNIQUE,
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql_clients) !== TRUE) {
    die('❌ Error creating clients table: ' . $conn->error);
}

// ✅ Create `client_documents` table if not exists
$sql_documents = "CREATE TABLE IF NOT EXISTS client_documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    document_name VARCHAR(255),
    document_path VARCHAR(255),
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id)
)";
if ($conn->query($sql_documents) !== TRUE) {
    die('❌ Error creating client_documents table: ' . $conn->error);
}

// ✅ Create uploads folder if not exists
$uploadDir = __DIR__ . '/uploads';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// ✅ Everything connected successfully
// Uncomment this line if you want to test connection success
// echo "✅ Connected successfully to MariaDB ($dbname)";
?>

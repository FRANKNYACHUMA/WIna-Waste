<?php
session_start();
include 'db.php';

if(!isset($_SESSION['client_id'])){
    header("Location: login.php");
    exit();
}

$client_id = $_SESSION['client_id'];
$request_id = $_GET['id'];
$status = $_GET['status'];

// Update status only if request belongs to this client
$stmt = $conn->prepare("UPDATE service_requests SET status=? WHERE id=? AND client_id=?");
$stmt->bind_param("sii", $status, $request_id, $client_id);
$stmt->execute();

header("Location: dashboard.php");
exit();
?>

<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['client_id'])) {
    header("Location: login.php");
    exit();
}

$client_id = $_SESSION['client_id'];

// Get form data
$company_name = $_POST['company_name'];
$contact_person = $_POST['contact_person'];
$services = $_POST['services'];
$address = $_POST['address'];
$phone_number = $_POST['phone_number'];

// Handle logo upload
$logo_path = null;
if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['logo']['tmp_name'];
    $fileName = $_FILES['logo']['name'];
    $fileSize = $_FILES['logo']['size'];
    $fileType = $_FILES['logo']['type'];
    $fileNameCmps = explode(".", $fileName);
    $fileExtension = strtolower(end($fileNameCmps));

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($fileExtension, $allowedExtensions)) {
        // Create uploads directory if not exists
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        $newFileName = 'logo_' . $client_id . '.' . $fileExtension;
        $dest_path = 'uploads/' . $newFileName;

        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            $logo_path = $dest_path;
        } else {
            echo "Error moving uploaded file.";
            exit;
        }
    } else {
        echo "Invalid file type. Only JPG, PNG, GIF allowed.";
        exit;
    }
}

// Update client info in database
if ($logo_path) {
    $stmt = $conn->prepare("UPDATE clients SET company_name=?, contact_person=?, services=?, address=?, phone_number=?, logo_path=? WHERE id=?");
    $stmt->bind_param("ssssssi", $company_name, $contact_person, $services, $address, $phone_number, $logo_path, $client_id);
} else {
    $stmt = $conn->prepare("UPDATE clients SET company_name=?, contact_person=?, services=?, address=?, phone_number=? WHERE id=?");
    $stmt->bind_param("sssssi", $company_name, $contact_person, $services, $address, $phone_number, $client_id);
}

if ($stmt->execute()) {
    header("Location: profile.php?success=1");
} else {
    echo "Failed to update profile.";
}
?>

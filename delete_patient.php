<?php
session_start();

// Check if 'id' parameter is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Invalid request. No patient ID provided.";
    exit();
}

include 'dbconnect.php';

$user_id = $_GET['id'];

// Prepare the DELETE statement
$stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {
    // Deletion successful, redirect back to manage patient users page
    $stmt->close();
    $conn->close();
    header("Location: manage_patient_users.php");
    exit();
} else {
    echo "Error deleting record: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

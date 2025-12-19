<?php
session_start();

// Database connection settings
$servername   = "localhost";
$db_username  = "root";
$db_password  = "";
$database     = "carecompass";

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process the form submission if POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $admin_id = isset($_POST['admin_id']) ? intval($_POST['admin_id']) : 0;
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    // Validate required fields
    if (empty($admin_id) || empty($email)) {
        echo "Error: Admin ID and Email are required.";
        exit();
    }

    // Decide whether to update the password or only the email
    if (!empty($password) || !empty($confirm_password)) {
        // Both password fields must match
        if ($password !== $confirm_password) {
            echo "Error: Passwords do not match.";
            exit();
        }
        // Hash the new password using bcrypt
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Prepare the update query for email and password
        $stmt = $conn->prepare("UPDATE admins SET email = ?, password = ? WHERE admin_id = ?");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("ssi", $email, $hashedPassword, $admin_id);
    } else {
        // Update only the email if no new password is provided
        $stmt = $conn->prepare("UPDATE admins SET email = ? WHERE admin_id = ?");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("si", $email, $admin_id);
    }

    // Execute the update statement
    if ($stmt->execute()) {
        echo "Admin details updated successfully. <a href='admin_dashboard.php'>Return to Dashboard</a>";
    } else {
        echo "Error updating admin details: " . $stmt->error;
    }
    $stmt->close();
}

$conn->close();
?>

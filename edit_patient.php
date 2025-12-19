<?php
session_start();

// Ensure the admin is logged in (adjust this check as needed)
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Database connection settings
$servername  = "localhost";
$db_username = "root";
$db_password = "";
$database    = "carecompass";

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if 'id' parameter is provided
if (!isset($_GET['id'])) {
    die("No user id provided.");
}
$user_id = intval($_GET['id']);

// Process form submission for updating user details
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name     = trim($_POST['full_name']);
    $email         = trim($_POST['email']);
    $phone_number  = trim($_POST['phone_number']);
    $NIC           = trim($_POST['NIC']);
    $date_of_birth = $_POST['date_of_birth'];
    $password      = $_POST['password'];  // New password (optional)

    if (!empty($password)) {
        // Hash the new password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone_number = ?, NIC = ?, date_of_birth = ?, password = ? WHERE user_id = ?");
        $stmt->bind_param("ssssssi", $full_name, $email, $phone_number, $NIC, $date_of_birth, $hashedPassword, $user_id);
    } else {
        // Update without changing the password
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone_number = ?, NIC = ?, date_of_birth = ? WHERE user_id = ?");
        $stmt->bind_param("sssssi", $full_name, $email, $phone_number, $NIC, $date_of_birth, $user_id);
    }
    
    if ($stmt->execute()) {
        // Redirect back to the manage patient users page with a success message
        header("Location: manage_patient_users.php?message=UserUpdated");
        exit();
    } else {
        echo "Error updating user: " . $stmt->error;
    }
    $stmt->close();
} else {
    // For GET requests, fetch current user data to pre-fill the form
    $stmt = $conn->prepare("SELECT full_name, email, phone_number, NIC, date_of_birth FROM users WHERE user_id=?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($full_name, $email, $phone_number, $NIC, $date_of_birth);
    if (!$stmt->fetch()) {
        die("User not found.");
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Patient User | Care Compass Hospitals</title>
  <link rel="stylesheet" href="edit_patient.css">
</head>
<body>
  <!-- Header -->
  <header>
    <div class="logo">
      <img src="images/logo.png" alt="Care Compass Logo">
      <h1>Care Compass Hospitals</h1>
    </div>
    <nav>
      <ul class="nav-links">
        <li><a href="admin_dashboard.php">Dashboard</a></li>
        <li><a href="manage_patient_users.php" class="active">Manage Patient Users</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <!-- Edit Patient User Form -->
  <div class="container">
    <h2>Edit Patient User</h2>
    <form method="post" action="edit_patient.php?id=<?php echo $user_id; ?>">
      <label for="full_name">Full Name:</label>
      <input type="text" name="full_name" id="full_name" value="<?php echo htmlspecialchars($full_name); ?>" required>

      <label for="email">Email:</label>
      <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required>

      <label for="phone_number">Phone Number:</label>
      <input type="tel" name="phone_number" id="phone_number" value="<?php echo htmlspecialchars($phone_number); ?>" required>

      <label for="NIC">NIC:</label>
      <input type="text" name="NIC" id="NIC" value="<?php echo htmlspecialchars($NIC); ?>" required>

      <label for="date_of_birth">Date of Birth:</label>
      <input type="date" name="date_of_birth" id="date_of_birth" value="<?php echo htmlspecialchars($date_of_birth); ?>" required>

      <label for="password">New Password (leave blank to keep current):</label>
      <input type="password" name="password" id="password">

      <button type="submit">Update User</button>
    </form>
  </div>

  <!-- Footer -->
  <footer> 
    <div class="footer-bottom">
      <p>© 2025 Care Compass Hospitals | All Rights Reserved</p>
    </div>
  </footer>
</body>
</html>

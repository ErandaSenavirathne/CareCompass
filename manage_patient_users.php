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

// Query to select patient users
$sql = "SELECT user_id, full_name, email, phone_number, NIC, date_of_birth FROM users";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Patient Users | Care Compass Hospitals</title>
  <link rel="stylesheet" href="manage_patient_users.css">
</head>
<body>
  <!-- Header -->
  <header>
    <div class="container header-container">
      <div class="logo-title">
        <img src="images/logo.png" alt="Care Compass Logo" class="logo">
        <h1>Care Compass Hospitals</h1>
      </div>
      <nav>
        <ul class="nav-links">
          <li><a href="admin_dashboard.php">Dashboard</a></li>
          <li><a href="manage_patient_users.php" class="active">Manage Patient Users</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  <div class="container">
    <h2>Manage Patient Users</h2>
    <table>
      <thead>
        <tr>
          <th>Patient ID</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Phone Number</th>
          <th>NIC</th>
          <th>Date of Birth</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result && $result->num_rows > 0) {
            // Output data for each patient
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['user_id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                echo "<td>" . htmlspecialchars($row['phone_number']) . "</td>";
                echo "<td>" . htmlspecialchars($row['NIC']) . "</td>";
                echo "<td>" . htmlspecialchars($row['date_of_birth']) . "</td>";
                echo "<td>
                        <a href='edit_patient.php?id=" . urlencode($row['user_id']) . "' class='btn edit-btn'>Edit</a>
                        <a href='delete_patient.php?id=" . urlencode($row['user_id']) . "' class='btn delete-btn' onclick=\"return confirm('Are you sure you want to delete this patient?');\">Delete</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No patient users found.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

  <!-- Footer -->
  <footer>
    <div class="footer-bottom">
      <p>© 2025 Care Compass Hospitals | All Rights Reserved</p>
    </div>
  </footer>

<?php
$conn->close();
?>
</body>
</html>

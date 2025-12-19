<?php
session_start();


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "carecompass";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to retrieve all feedback records
$sql = "SELECT feedback_id, user_id, name, email, branch, doctor_id, feedback FROM feedback";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>View Admin Feedbacks | Care Compass Hospitals</title>
  <link rel="stylesheet" href="admin_view_feedback.css">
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
          <li><a href="admin_view_feedback.php" class="active">Feedback</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  <div class="container">
    <h2>User Feedbacks</h2>
    <table>
      <thead>
        <tr>
          <th>Feedback ID</th>
          <th>User ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Branch</th>
          <th>Doctor ID</th>
          <th>Feedback</th>
        </tr>
      </thead>
      <tbody>
        <?php
          if ($result && $result->num_rows > 0) {
              while($row = $result->fetch_assoc()) {
                  echo "<tr>";
                  echo "<td>" . htmlspecialchars($row['feedback_id']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['user_id']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['branch']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['doctor_id']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['feedback']) . "</td>";
                  echo "</tr>";
              }
          } else {
              echo "<tr><td colspan='7'>No feedback found.</td></tr>";
          }
        ?>
      </tbody>
    </table>
  </div>

  <!-- Footer -->
  <footer>
    <div class="footer-container">
      <p>© 2025 Care Compass Hospitals | All Rights Reserved</p>
    </div>
  </footer>
</body>
</html>
<?php
$conn->close();
?>

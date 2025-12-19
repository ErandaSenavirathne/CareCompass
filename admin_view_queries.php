<?php
session_start();

// Ensure the admin is logged in; otherwise, redirect to login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.html");
    exit();
}

// Database connection settings
$servername  = "localhost";
$db_username = "root";       // Adjust as needed
$db_password = "";           // Adjust as needed
$database    = "carecompass";

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to get all queries from the queries table
$query = "SELECT query_id, user_id, name, email, phone_number, message FROM queries ORDER BY query_id DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>View Queries | Admin Dashboard</title>
  <link rel="stylesheet" href="admin_view_queries.css">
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
       
        <li><a href="admin_view_queries.php" class="active">View Queries</a></li>
        
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <!-- Main Content: Queries Table -->
  <div class="queries-container">
    <h2>All User Queries</h2>
    <table>
      <thead>
        <tr>
          <th>Query ID</th>
          <th>User ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone Number</th>
          <th>Message</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?php echo htmlspecialchars($row['query_id']); ?></td>
              <td><?php echo htmlspecialchars($row['user_id']); ?></td>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo htmlspecialchars($row['email']); ?></td>
              <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
              <td><?php echo htmlspecialchars($row['message']); ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="6">No queries found.</td>
          </tr>
        <?php endif; ?>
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
// Close the database connection
$conn->close();
?>
</body>
</html>

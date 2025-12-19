<?php
// view_test_reports.php

// Database connection settings
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "carecompass";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve all test reports
$sql = "SELECT report_id, user_id, email, test_name, file_path, upload_date FROM test_reports";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratory Services - Care Compass Hospitals</title>
    <link rel="stylesheet" href="view_test_reports.css">
</head>
<body>
    <!-- Header -->
    <header>
    <div class="header-container">
      <div class="logo-title">
        <img src="images/logo.png" alt="Care Compass Logo" class="logo">
        <h1>Care Compass Hospitals</h1>
      </div>
      <nav>
        <ul class="nav-links">
            <li><a href="index_logged_in.php">Home</a></li>
            <li><a href="doctors.php">Doctors</a></li>
            <li><a href="query.php">Query</a></li>
          <li><a href="add_feedback.php" >Feedback</a></li>
          <li><a href="view_test_reports.php" class="active">Test Reports</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <div class="container">
    <h2>Test Reports</h2>
    <?php if ($result && $result->num_rows > 0): ?>
      <table>
        <thead>
          <tr>
            <th>Report ID</th>
            <th>User ID</th>
            <th>Email</th>
            <th>Test Name</th>
            <th>File</th>
            <th>Upload Date</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['report_id']) ?></td>
              <td><?= htmlspecialchars($row['user_id']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><?= htmlspecialchars($row['test_name']) ?></td>
              <td>
                <?php if (!empty($row['file_path'])): ?>
                  <a href="<?= htmlspecialchars($row['file_path']) ?>" target="_blank">View Report</a>
                <?php else: ?>
                  N/A
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($row['upload_date']) ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>No test reports found.</p>
    <?php endif; ?>
  </div>
  <?php $conn->close(); ?>

    <!-- Footer -->
    
    <footer>
        <div class="footer-container">
            <!-- Hospital Description -->
            <div class="footer-section about">
                <h2>Care Compass Hospitals</h2>
                <p>Your trusted healthcare provider, offering world-class medical services with expert professionals and advanced technology.</p>
                <p>Committed to compassionate care and excellence in healthcare.</p>
            </div>

            <!-- Emergency Hotline -->
            <div class="footer-section emergency">
                <h3>Emergency Hotline</h3>
                <p><strong>📞 24/7 Support:</strong> +94 123 456 789</p>
                <p><strong>🏥 Ambulance Service:</strong> +94 987 654 321</p>
            </div>

            <!-- Quick Links -->
            <div class="footer-section quick-links">
                <h3>Quick Links</h3>
                <ul>
                <li><a href="index_logged_in.php">🏠 Home</a></li>
                    <li><a href="services/general-care.html">🩺 General Care</a></li>
                    <li><a href="services/surgery.html">🔪 Surgery</a></li>
                    <li><a href="services/pediatrics.html">👶 Pediatrics</a></li>
                    <li><a href="services/lab-services.html">🧪 Laboratory Services</a></li>
                    <li><a href="services/emergency-care.html">🚑 Emergency Care</a></li>
                    <li><a href="services/radiology.html">📷 Radiology</a></li>
                    <li><a href="services/mental-health.html">🧠 Mental Health</a></li>
                    <li><a href="services/pharmacy.html">💊 Pharmacy</a></li>
                    <li><a href="services/physiotherapy.html">🏃 Physiotherapy</a></li>
                    <li><a href="services/cardiology.html">❤️ Cardiology</a></li>
                </ul>
            </div>

            <!-- Social Media -->
            <div class="footer-section social">
                <h3>Follow Us</h3>
                <div class="social-icons">
                    <a href="https://facebok.com"><img src="images/facebook-icon.svg" alt="Facebook"></a>
                    <a href="https://twitter.com"><img src="images/twitter-icon.svg" alt="Twitter"></a>
                    <a href="https://instagram.com"><img src="images/instagram-icon.svg" alt="Instagram"></a>
                    
                </div>
               
            </div>
        </div>

        <div class="footer-bottom">
            <p>© 2025 Care Compass Hospitals | All Rights Reserved</p>
        </div>
    </footer>
</body>
</html>

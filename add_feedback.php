<?php
// Start session if needed
session_start();

// Database connection settings
$servername  = "localhost";
$db_username = "root";
$db_password = "";
$database    = "carecompass";

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form submission if request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize form fields
    $user_id   = isset($_POST['user_id']) ? trim($_POST['user_id']) : "";
    $name      = isset($_POST['name']) ? trim($_POST['name']) : "";
    $email     = isset($_POST['email']) ? trim($_POST['email']) : "";
    $branch    = isset($_POST['branch']) ? trim($_POST['branch']) : "";
    $doctor_id = isset($_POST['doctor_id']) ? trim($_POST['doctor_id']) : "";
    $feedback  = isset($_POST['feedback']) ? trim($_POST['feedback']) : "";

    // Simple validation (you can expand this as needed)
    if (empty($name) || empty($email) || empty($branch) || empty($doctor_id) || empty($feedback)) {
        echo "<script>alert('Please fill in all required fields.'); window.history.back();</script>";
        exit();
    }

    // Prepare SQL INSERT statement
    $stmt = $conn->prepare("INSERT INTO feedback (user_id, name, email, branch, doctor_id, feedback) VALUES (?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ssssss", $user_id, $name, $email, $branch, $doctor_id, $feedback);

    if ($stmt->execute()) {
        echo "<script>alert('Feedback submitted successfully.'); window.location.href = 'index_logged_in.php';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "'); window.history.back();</script>";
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
  <title>Submit Feedback | Care Compass Hospitals</title>
  <link rel="stylesheet" href="add_feedback.css">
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
          <li><a href="add_feedback.php" class="active">Feedback</a></li>
          <li><a href="view_test_reports.php">Test Reports</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- Feedback Form Container -->
  <div class="feedback-container">
    <h2>Submit Your Feedback</h2>
    <form action="add_feedback.php" method="post">

      <label for="user_id">User ID:</label>
      <input type="text" id="user_id" name="user_id" placeholder="Your User ID">

      <label for="name">Full Name:</label>
      <input type="text" id="name" name="name" placeholder="Your Name" required>
      
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" placeholder="Your Email" required>
      
      <label for="branch">Branch:</label>
      <input type="text" id="branch" name="branch" placeholder="Branch" required>
      
      <label for="doctor_id">Doctor ID:</label>
      <input type="text" id="doctor_id" name="doctor_id" placeholder="Doctor ID" required>
      
      <label for="feedback">Feedback:</label>
      <textarea id="feedback" name="feedback" rows="5" placeholder="Your feedback" required></textarea>
      
      <button type="submit" class="btn">Submit Feedback</button>
    </form>
  </div>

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

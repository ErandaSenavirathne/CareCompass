<?php
// Database connection
$servername = "localhost";
$username = "root"; // Change if necessary
$password = ""; // Change if necessary
$database = "carecompass";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $user_id = $_POST['user_id'];
    $email = $_POST['email'];
    $test_name = $_POST['test_name'];
    $upload_date = date("Y-m-d H:i:s");

    // File upload handling
    $target_dir = "uploads/"; // Directory where files will be stored
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true); // Create directory if it doesn't exist
    }

    $file_name = basename($_FILES["reportFile"]["name"]);
    $target_file = $target_dir . time() . "_" . $file_name; // Unique file name
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Allowed file types
    $allowed_types = array("pdf", "jpg", "jpeg", "png");

    if (in_array($file_type, $allowed_types)) {
        if (move_uploaded_file($_FILES["reportFile"]["tmp_name"], $target_file)) {
            // Insert data into database
            $stmt = $conn->prepare("INSERT INTO test_reports (user_id, email, test_name, file_path, upload_date) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $user_id, $email, $test_name, $target_file, $upload_date);

            if ($stmt->execute()) {
                echo "<script>alert('Test report uploaded successfully!'); window.location.href='upload_test_reports.php';</script>";
            } else {
                echo "<script>alert('Error saving data.'); window.history.back();</script>";
            }
            $stmt->close();
        } else {
            echo "<script>alert('File upload failed.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Invalid file type. Only PDF, JPG, JPEG, and PNG allowed.'); window.history.back();</script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Upload Test Report | Care Compass Hospitals</title>
  <link rel="stylesheet" href="upload_test_reports.css">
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
          <li><a href="admin_dashboard.php">Dashboard</a></li>
          <li><a href="upload_test_reports.php" class="active">Upload Test Report</a></li>
          
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  <div class="container">
    <h2>Upload Test Report</h2>
    <form action="upload_test_reports.php" method="post" enctype="multipart/form-data">
      <label for="user_id">User ID:</label>
      <input type="text" id="user_id" name="user_id" placeholder="Enter User ID" required>

      <label for="email">Email:</label>
      <input type="email" id="email" name="email" placeholder="Enter Email" required>

      <label for="test_name">Test Name:</label>
      <input type="text" id="test_name" name="test_name" placeholder="Enter Test Name" required>

      <label for="reportFile">Upload File:</label>
      <input type="file" id="reportFile" name="reportFile" accept=".pdf, image/*" required>

      <button type="submit" class="btn upload-btn">Upload Report</button>
    </form>
  </div>

  <!-- Footer -->
  <footer>
    <div class="footer-container">
      <p>© 2025 Care Compass Hospitals | All Rights Reserved</p>
    </div>
  </footer>
</body>
</html>

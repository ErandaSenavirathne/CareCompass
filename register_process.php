<?php
// register_process.php

session_start();

// Database connection settings
$servername = "localhost";     // Change if needed
$db_username   = "root";       // Your DB username
$db_password   = "";           // Your DB password
$database   = "carecompass";   // Your DB name

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables for messages
$error = "";

// Process the registration if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data safely
    $full_name       = isset($_POST['fullName']) ? trim($_POST['fullName']) : '';
    $email           = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone_number    = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $NIC             = isset($_POST['nic']) ? trim($_POST['nic']) : '';
    $date_of_birth   = isset($_POST['dob']) ? $_POST['dob'] : '';
    $password_input  = isset($_POST['password']) ? $_POST['password'] : '';
    $confirmPassword = isset($_POST['confirmPassword']) ? $_POST['confirmPassword'] : '';

    // Validate that all required fields are filled
    if (empty($full_name) || empty($email) || empty($phone_number) || empty($NIC) || empty($date_of_birth) || empty($password_input)) {
        $error = "Error: All fields are required.";
    } elseif ($password_input !== $confirmPassword) {
        $error = "Error: Passwords do not match. Please try again.";
    } else {
        // Hash the password using the default algorithm (bcrypt)
        $hashedPassword = password_hash($password_input, PASSWORD_DEFAULT);

        // Prepare SQL statement to insert a new user
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone_number, NIC, date_of_birth, password) VALUES (?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            $error = "Prepare failed: " . $conn->error;
        } else {
            $stmt->bind_param("ssssss", $full_name, $email, $phone_number, $NIC, $date_of_birth, $hashedPassword);

            // Execute the statement
            if ($stmt->execute()) {
                // Registration successful; redirect to login page
                $stmt->close();
                $conn->close();
                header("Location: login.php");
                exit();
            } else {
                $error = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

// Close the database connection (if still open)
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register for Services</title>
    <link rel="stylesheet" href="register_process.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="logo">
            <img src="images/logo.png" alt="Care Compass Logo">
            <h1>Care Compass Hospitals</h1>
        </div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="doctors.php">Doctors</a></li>
                
                <li><a href="login.php">Login</a></li>
            </ul>
        </nav>
    </header>

    <!-- Main Content -->
    <div class="container">
        <h2>Register for Services</h2>
        <!-- Display error messages if any -->
        <?php
        if (!empty($error)) {
            echo "<p style='color: red;'>$error</p>";
        }
        ?>
        <!-- Registration Form -->
        <form action="register_process.php" method="post">
            <label for="fullName">Full Name:</label>
            <input type="text" id="fullName" name="fullName" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone" name="phone" required>

            <label for="nic">NIC Number:</label>
            <input type="text" id="nic" name="nic" required>

            <label for="dob">Date of Birth:</label>
            <input type="date" id="dob" name="dob" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <label for="confirmPassword">Confirm Password:</label>
            <input type="password" id="confirmPassword" name="confirmPassword" required>

            <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="login.php" >Login now</a></p>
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
                    <li><a href="index.php">🏠 Home</a></li>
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
                    <a href="https://facebook.com"><img src="images/facebook-icon.svg" alt="Facebook"></a>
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

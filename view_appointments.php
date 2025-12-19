<?php
// view_appointments.php

session_start();

// Database connection settings
$servername   = "localhost";
$db_username  = "root";
$db_password  = "";
$database     = "carecompass";

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve all appointments
$sql = "SELECT appointment_id, patient_name, email, phone_number, branch, doctor_id, appointment_date, appointment_time, reason, status FROM appointments";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Appointments</title>
    <link rel="stylesheet" href="view_appointments.css">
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
            <li><a href="index_logged_in.php" class="active">Home</a></li>
                    <li><a href="doctors.php">Doctors</a></li>
                    <li><a href="query.php">Query</a></li>
                    <li><a href="add_feedback.php">Add Feedback</a></li>
                    <li><a href="view_test_reports.php">Test Reports</a></li>
                    <li><a href="add_appointment.php">Add appointment</a></li>
            </ul>
        </nav>
    </header>

    <!-- Main Content -->
    <div class="container">
        <h2>View Appointments</h2>
        <table>
            <thead>
                <tr>
                    <th>Appointment ID</th>
                    <th>Patient Name</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>Branch</th>
                    <th>Doctor ID</th>
                    <th>Appointment Date</th>
                    <th>Appointment Time</th>
                    <th>Reason</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['appointment_id']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['patient_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['phone_number']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['branch']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['doctor_id']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['appointment_date']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['appointment_time']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['reason']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='10'>No appointments found.</td></tr>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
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
                    <li><a href="about.html">📖 About Us</a></li>
                    <li><a href="general-care.html">🩺 General Care</a></li>
                    <li><a href="surgery.html">🔪 Surgery</a></li>
                    <li><a href="pediatrics.html">👶 Pediatrics</a></li>
                    <li><a href="lab-services.html">🧪 Laboratory Services</a></li>
                    <li><a href="emergency-care.html">🚑 Emergency Care</a></li>
                    <li><a href="radiology.html">📷 Radiology</a></li>
                    <li><a href="mental-health.html">🧠 Mental Health</a></li>
                    <li><a href="pharmacy.html">💊 Pharmacy</a></li>
                    <li><a href="physiotherapy.html">🏃 Physiotherapy</a></li>
                    <li><a href="cardiology.html">❤️ Cardiology</a></li>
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

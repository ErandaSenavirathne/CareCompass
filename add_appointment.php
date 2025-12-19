<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Scheduling | Care Compass</title>
    <link rel="stylesheet" href="add_appointment.css">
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
                <li><a href="index_logged_in.php" >Home</a></li>
                    <li><a href="doctors.php">Doctors</a></li>
                    <li><a href="query.php">Query</a></li>
                    <li><a href="add_feedback.php">Add Feedback</a></li>
                    <li><a href="view_test_reports.php">Test Reports</a></li>
                    <li><a href="view_appointments.php">View appointment</a></li>
            </ul>
        </nav>
    </header>

    <!-- Appointment Scheduling Form -->
    <div class="appointment-container">
        <h2>Schedule an Appointment</h2>
        <form action="appointment_process.php" method="post">
            <label for="name">Patient Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone" name="phone" required>

            <label for="branch">Select Branch:</label>
            <select id="branch" name="branch" required>
                <option value="Kandy">Kandy</option>
                <option value="Colombo">Colombo</option>
                <option value="Kurunegala">Kurunegala</option>
            </select>

            <label for="doctorID">Doctor ID:</label>
            <input type="doctorID" id="doctorID" name="doctorID" required>

            

            <label for="date">Appointment Date:</label>
            <input type="date" id="date" name="date" required>

            <label for="time">Appointment Time:</label>
            <input type="time" id="time" name="time" required>

            <label for="reason">Reason for Appointment:</label>
            <textarea id="reason" name="reason" rows="4" required></textarea>

            <button type="submit">Schedule Now</button>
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

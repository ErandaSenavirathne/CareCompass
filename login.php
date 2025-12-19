
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Care Compass</title>
    <link rel="stylesheet" href="login.css">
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
                <li><a href="index_logged_in.php">Home</a></li>
                <li><a href="doctors.php">Doctors</a></li>
            </ul>
        </nav>
    </header>

    <!-- Login Form -->
    <div class="login-container">
        <h2>Login</h2>
        <form action="login_process.php" method="post">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <div class="button-group">
                <button type="submit" name="user_login">User Login</button>
                <button type="submit" name="admin_login" class="admin-btn">Admin Login</button>
            </div>
            <p>don't have an account? <a href="register_process.php" >Register now</a></p>
            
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

<?php
session_start();
$isLoggedIn = isset($_SESSION['email']);

include 'dbconnect.php';


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Care Compass Hospitals</title>
    <link rel="stylesheet" href="doctors.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="logo">
            <h1>Care Compass Hospitals</h1>
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="doctors.php" class="active">Doctors</a></li>
                <li><a href="query.php">Query</a></li>
                    <li><a href="add_feedback.php">Add Feedback</a></li>
                    <li><a href="view_test_reports.php">Test Reports</a></li>
            </ul>
        </nav>
    </header>

    <!-- About Section -->
    <section class="about">
        <div class="container">
            <h2>About Us</h2>
            <p>Welcome to Care Compass Hospitals, where your health is our priority. We provide exceptional medical care with a focus on compassion and excellence. Our team of skilled professionals is here to ensure you receive the best treatment tailored to your needs.</p>
        </div>
    </section>

    <!-- Doctors and Staff Section -->
    <section class="team">
        <div class="container">
            <h2>Meet Our Team</h2>

            <!-- Cardiology Section -->
            <div class="team-card">
                <h3>Cardiology</h3>
                <div class="profile">
                    <img src="images/doctor1.jpg" alt="Dr. John Doe">
                    <div class="details">
                        <h4>doctor ID: 001</h4>
                        <p><strong>Name :</strong>Dr. John Doe</p>
                        <p><strong>Contact:</strong>+1 234 567 890</p>
                        <p><strong>Branch:</strong> Kandy</p>
                        <p><strong>Specialty:</strong> Interventional Cardiology</p>   
                    </div>
                </div>
                <div class="profile">
                    <img src="images/doctor2.jpg" alt="Dr. Jane Smith">
                    <div class="details">
                        <h4>doctor ID: 002</h4>
                        <p><strong>Name :</strong>Dr. Jane Smith</p>
                        <p><strong>Contact:</strong>+1 234 567 890</p>
                        <p><strong>Branch:</strong> Colombo</p>
                        <p><strong>Specialty:</strong> Pediatric Cardiology</p>
                    </div>
                </div>
            </div>

            <!-- Neurology Section -->
            <div class="team-card">
                <h3>Neurology</h3>
                <div class="profile">
                    <img src="images/doctor3.jpg" alt="Dr. Emily White">
                    <div class="details">
                        <h4>doctor ID: 003</h4>
                        <p><strong>Name :</strong>Dr. Emily White</p>
                        <p><strong>Contact:</strong>+1 234 567 892</p>
                        <p><strong>Branch:</strong> Kurunagala</p>
                        <p><strong>Specialty:</strong> Stroke and Neuro-rehabilitation</p>
                    </div>
                </div>
                <div class="profile">
                    <img src="images/doctor4.jpg" alt="Dr. Michael Brown">
                    <div class="details">
                        <h4>doctor ID: 004</h4>
                        <p><strong>Name :</strong>Dr. Michael Brown</p>
                        <p><strong>Contact:</strong>+1 234 567 893</p>
                        <p><strong>Branch:</strong> Kandy</p>
                        <p><strong>Specialty:</strong> Epilepsy and Movement Disorders</p>
                    </div>
                </div>
            </div>

            <!-- Pediatrics Section -->
            <div class="team-card">
                <h3>Pediatrics</h3>
                <div class="profile">
                    <img src="images/doctor5.jpg" alt="Dr. Sarah Green">
                    <div class="details">
                        <h4>doctor ID: 005</h4>
                        <p><strong>Name :</strong>Dr. Sarah Green</p>
                        <p><strong>Contact:</strong>+1 234 567 894</p>
                        <p><strong>Branch:</strong> Colombo</p>
                        <p><strong>Specialty:</strong> Pediatric Nutrition and Growth</p>
                    </div>
                </div>
                <div class="profile">
                    <img src="images/doctor6.jpg" alt="Dr. Daniel Lee">
                    <div class="details">
                        <h4>doctor ID: 006</h4>
                        <p><strong>Name :</strong>Dr. Daniel Lee</p>
                        <p><strong>Contact:</strong>+1 234 567 895</p>
                        <p><strong>Branch:</strong> Kurunagala</p>
                        <p><strong>Specialty:</strong> Pediatric Infectious Diseases</p>
                    </div>
                </div>
            </div>

            <!-- General Surgery Section -->
            <div class="team-card">
                <h3>General Surgery</h3>
                <div class="profile">
                    <img src="images/doctor7.jpg" alt="Dr. Anna Taylor">
                    <div class="details">
                        <h4>doctor ID: 007</h4>
                        <p><strong>Name :</strong>Dr. Anna Taylor</p>
                        <p><strong>Contact:</strong>+1 234 567 896</p>
                        <p><strong>Branch:</strong> Kandy</p>
                        <p><strong>Specialty:</strong> Laparoscopic and Minimally Invasive Surgery</p>
                    </div>
                </div>
                <div class="profile">
                    <img src="images/doctor8.jpg" alt="Dr. Ryan Walker">
                    <div class="details">
                        <h4>doctor ID: 008</h4>
                        <p><strong>Name :</strong>Dr. Ryan Walker</p>
                        <p><strong>Contact:</strong>+1 234 567 897</p>
                        <p><strong>Branch:</strong> Colombo</p>
                        <p><strong>Specialty:</strong> Trauma and Emergency Surgery</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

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

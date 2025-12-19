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
    <title>Care Compass Hospitals</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="logo-title">
                <img src="images/logo.png" alt="Care Compass Logo" class="logo" width="15%" height="15%">
                <h1>Care Compass Hospitals</h1>
            </div>
            <nav>
                <ul class="nav-links">
                    <li><a href="index_logged_in.php" class="active">Home</a></li>
                    <li><a href="doctors.php">Doctors</a></li>
                    <li><a href="query.php">Query</a></li>
                    <li><a href="add_feedback.php">Add Feedback</a></li>
                    <li><a href="view_test_reports.php">Test Reports</a></li>
                    <li class="dropdown">
                        <a href="#">Appointments &#9662;</a>  <!-- Unicode for Down Arrow -->
                        <ul class="dropdown-menu">
                            <li><a href="add_appointment.php">Add appointment</a></li>
                            <li><a href="view_appointments.php">View appointment</a></li>
                        </ul>
                        <li><a href="logout.php">Logout</a></li> 
                    </li>
                </ul>
            </nav>
            <div class="social-media-header">
                <a href="https://facebook.com" target="_blank" class="social-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                        <path d="M512 256C512 114.6 397.4 0 256 0S0 114.6 0 256C0 376 82.7 476.8 194.2 504.5V334.2H141.4V256h52.8V222.3c0-87.1 39.4-127.5 125-127.5c16.2 0 44.2 3.2 55.7 6.4V172c-6-.6-16.5-1-29.6-1c-42 0-58.2 15.9-58.2 57.2V256h83.6l-14.4 78.2H287V510.1C413.8 494.8 512 386.9 512 256h0z" />
                    </svg>
                </a>
                <a href="https://twitter.com" target="_blank" class="social-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                        <path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z" />
                    </svg>
                </a>
                <a href="https://instagram.com" target="_blank" class="social-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                        <path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z" />
                    </svg>
                </a>
            </div>
        </div>
    </header>

    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Welcome to Care Compass Hospitals</h1>
            <p>Your Health, Our Priority</p>
            <button onclick="scrollToSection('services')">Explore Services</button>
        </div>
    </section>

    <section id="services">
        <h2>Our Services</h2>
        <div class="services-container">
            <a href="services/general-care.html" target="_self" class="service-card">
                <img src="images/general-care.jpg" alt="General Care">
                <div class="card-content">
                    <h3>General Care</h3>
                    <p>Comprehensive healthcare services for all ages.</p>
                </div>
            </a>
            <a href="services/surgery.html" target="_self" class="service-card">
                <img src="images/surgery.jpg" alt="Surgery">
                <div class="card-content">
                    <h3>Surgery</h3>
                    <p>State-of-the-art surgical procedures and care.</p>
                </div>
            </a>
            <a href="services/pediatrics.html" target="_self" class="service-card">
                <img src="images/pediatrics.jpg" alt="Pediatrics">
                <div class="card-content">
                    <h3>Pediatrics</h3>
                    <p>Specialized care for infants, children, and adolescents.</p>
                </div>
            </a>
            <a href="services/lab-services.html" target="_self" class="service-card">
                <img src="images/laboratory.jpg" alt="Laboratory Services">
                <div class="card-content">
                    <h3>Laboratory Services</h3>
                    <p>Accurate and reliable diagnostic testing.</p>
                </div>
            </a>
            <a href="services/emergency-care.html" target="_self" class="service-card">
                <img src="images/emergency.jpg" alt="Emergency Care">
                <div class="card-content">
                    <h3>Emergency Care</h3>
                    <p>24/7 emergency medical services and trauma care.</p>
                </div>
            </a>
            <a href="services/radiology.html" target="_self" class="service-card">
                <img src="images/radiology.jpg" alt="Radiology">
                <div class="card-content">
                    <h3>Radiology</h3>
                    <p>Advanced imaging services for accurate diagnostics.</p>
                </div>
            </a>
            <a href="services/mental-health.html" target="_self" class="service-card">
                <img src="images/mental-health.jpg" alt="Mental Health">
                <div class="card-content">
                    <h3>Mental Health</h3>
                    <p>Compassionate support for mental health and well-being.</p>
                </div>
            </a>
            <a href="services/pharmacy.html" target="_self" class="service-card">
                <img src="images/pharmacy.jpg" alt="Pharmacy">
                <div class="card-content">
                    <h3>Pharmacy</h3>
                    <p>On-site pharmacy for convenient medication access.</p>
                </div>
            </a>
            <a href="services/physiotherapy.html" target="_self" class="service-card">
                <img src="images/physiotherapy.jpg" alt="Physiotherapy">
                <div class="card-content">
                    <h3>Physiotherapy</h3>
                    <p>Rehabilitation services to restore physical health.</p>
                </div>
            </a>
            <a href="services/cardiology.html" target="_self" class="service-card">
                <img src="images/cardiology.jpg" alt="Cardiology">
                <div class="card-content">
                    <h3>Cardiology</h3>
                    <p>Comprehensive cardiac care and treatment.</p>
                </div>
            </a>
        </div>


    </section>

    <!-- About Section -->
    <section id="about">
        <h2>About Us</h2>
        <div class="about-container">
            <img src="images/about-us.jpg" alt="About Us" class="about-image" height="60%" width="60%">
            <p>
                Care Compass Hospitals is dedicated to providing world-class healthcare services.
                With state-of-the-art facilities, a team of expert medical professionals,
                and a patient-centric approach, we ensure the best care for our community.
            </p>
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

    <script src="script.js"></script>
</body>
</html>

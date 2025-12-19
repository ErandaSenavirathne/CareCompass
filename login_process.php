<?php
session_start();

// Database connection settings
$servername   = "localhost";     // Adjust if needed
$db_username  = "root";          // Your DB username
$db_password  = "";              // Your DB password
$database     = "carecompass";   // Your DB name

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process the login if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve email and password from the form
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Ensure both fields are filled
    if (empty($email) || empty($password)) {
        echo "Please enter both email and password.";
        exit();
    }

    // Check which login button was clicked
    if (isset($_POST['user_login'])) {
        // --- User Login ---
        $stmt = $conn->prepare("SELECT user_id, full_name, email, password FROM users WHERE email = ?");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        // Verify a single matching record exists
        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            // Verify password using PHP's password_verify() function
            if (password_verify($password, $row['password'])) {
                // Set session variables for the logged-in user
                $_SESSION['user_id']   = $row['user_id'];
                $_SESSION['full_name'] = $row['full_name'];
                $_SESSION['email']     = $row['email'];
                // Redirect to the user's home page
                header("Location:index_logged_in.php");
                exit();
            } else {
                echo "Invalid password for user.";
            }
        } else {
            echo "No user found with that email.";
        }
        $stmt->close();

    } elseif (isset($_POST['admin_login'])) {
        // --- Admin Login ---
        $stmt = $conn->prepare("SELECT admin_id, email, password FROM admins WHERE email = ?");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        // Verify a single matching record exists
        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            // Verify the password
            if (password_verify($password, $row['password'])) {
                // Set session variables for the logged-in admin
                $_SESSION['admin_id'] = $row['admin_id'];
                $_SESSION['email']    = $row['email'];
                // Redirect to the admin dashboard page
                header("Location: admin_dashboard.php");
                exit();
            } else {
                echo "Invalid password for admin.";
            }
        } else {
            echo "No admin found with that email.";
        }
        $stmt->close();
    }
}

// Close the database connection
$conn->close();
?>

<?php
session_start(); // Start session to store appointment details
include 'dbconnect.php';
 // Include the database connection file

// Ensure the user is logged in
if (!isset($_SESSION['email'])) {
    die("Error: You must be logged in to book an appointment.");
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data safely
    $patient_name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone_number = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $branch = isset($_POST['branch']) ? trim($_POST['branch']) : '';
    $doctor_id = isset($_POST['doctorID']) ? trim($_POST['doctorID']) : '';
    $appointment_date = isset($_POST['date']) ? $_POST['date'] : '';
    $appointment_time = isset($_POST['time']) ? $_POST['time'] : '';
    $reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';

    // Default appointment status
    $status = "Pending";

    // Validate required fields
    if (empty($patient_name) || empty($email) || empty($phone_number) || empty($branch) || empty($doctor_id) || empty($appointment_date) || empty($appointment_time) || empty($reason)) {
        die("Error: All fields are required.");
    }

    // Insert appointment into database
    $stmt = $conn->prepare("INSERT INTO appointments (patient_name, email, phone_number, branch, doctor_id, appointment_date, appointment_time, reason, status)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("Database Error: " . $conn->error);
    }

    $stmt->bind_param("sssssssss", $patient_name, $email, $phone_number, $branch, $doctor_id, $appointment_date, $appointment_time, $reason, $status);

    if ($stmt->execute()) {
        // Get the last inserted appointment ID
        $appointment_id = $conn->insert_id;

        // Fetch doctor name
        $doctor_stmt = $conn->prepare("SELECT doctor_name FROM doctors WHERE doctor_id = ?");
        $doctor_stmt->bind_param("i", $doctor_id);
        $doctor_stmt->execute();
        $doctor_result = $doctor_stmt->get_result();
        $doctor_name = ($doctor_result->num_rows > 0) ? $doctor_result->fetch_assoc()['doctor_name'] : 'Unknown Doctor';

        // Store appointment details in session
        $_SESSION['appointment_id'] = $appointment_id;
        $_SESSION['doctor_id'] = $doctor_id;
        $_SESSION['doctor_name'] = $doctor_name;
        

        // Redirect to payment page
        header("Location: payment_process.php?appointment_id=$appointment_id&doctor_id=$doctor_id");
exit();

    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>

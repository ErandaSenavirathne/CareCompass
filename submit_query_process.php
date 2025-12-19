<?php
// Check if the form is submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize form data
    $name    = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email   = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $phone   = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

    // Validate required fields
    if (!$name || !$email || !$phone || !$message) {
        echo "<script>alert('All fields are required!'); window.history.back();</script>";
        exit();
    }

    // Optional: Retrieve the user_id from session if available.
    // If not, set it to NULL (make sure your table accepts NULL for user_id).
    session_start();
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

    // Database connection details
    $servername = "localhost";
    $username   = "root";         // change as needed
    $password   = "";             // change as needed
    $database   = "carecompass";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $database);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare the SQL statement.
    // Assuming query_id is auto-increment, we only need to insert user_id, name, email, phone_number, and message.
    $sql = "INSERT INTO queries (user_id, name, email, phone_number, message) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        error_log("SQL error: " . $conn->error);
        echo "<script>alert('Database error. Please try again later.'); window.location.href='submit_query.html';</script>";
        exit();
    }

    // Bind parameters. For user_id, if it's null, we need to handle it correctly.
    // One approach is to use the "i" type for integers.
    // If $user_id is null, set it to null and bind it.
    // Note: mysqli bind_param doesn't accept null values directly; if user_id is null,
    // you can either change the query to omit it or set it to NULL in SQL.
    // Here, we assume the field accepts NULL.
    $stmt->bind_param("issss", $user_id, $name, $email, $phone, $message);

    // Execute the statement
    if ($stmt->execute()) {
        echo "<script>alert('Your query has been submitted successfully!'); window.location.href='index_logged_in.php';</script>";
    } else {
        error_log("Execute error: " . $stmt->error);
        echo "<script>alert('Error submitting your query. Please try again.'); window.location.href='submit_query.html';</script>";
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
} else {
    // If not a POST request, redirect back to the form.
    echo "<script>alert('Invalid access. Please submit the form.'); window.location.href='submit_query.html';</script>";
    exit();
}
?>

<?php
session_start();
include('dbconnect.php');


$appointment_id = $_SESSION['appointment_id'];
$doctor_id = $_SESSION['doctor_id'];
$doctor_name = $_SESSION['doctor_name']; // If needed
$appointment_id = isset($_GET['appointment_id']) ? $_GET['appointment_id'] : (isset($_SESSION['appointment_id']) ? $_SESSION['appointment_id'] : '');
$doctor_id = isset($_GET['doctor_id']) ? $_GET['doctor_id'] : (isset($_SESSION['doctor_id']) ? $_SESSION['doctor_id'] : '');
if (empty($appointment_id) || empty($doctor_id)) {
    die("Error: Missing appointment or doctor details.");
}

// Fetch doctor's fee
$stmt = $conn->prepare("SELECT fee FROM doctors WHERE doctor_id = ?");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();
$doctor_fee = ($result->num_rows > 0) ? $result->fetch_assoc()['fee'] : 0;
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Payment Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 400px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            background-color: #f9f9f9;
        }
        .form-container label {
            display: block;
            margin-bottom: 10px;
        }
        .form-container input {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .form-container button {
            width: 100%;
            padding: 10px;
            background-color: #0a2a43;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
        }
        .form-container button:hover {
            background-color: #0a2a43;
        }
    </style>
</head>
<body>
    <h2>Payment Details</h2>
    <p><strong>Appointment ID:</strong> <?= htmlspecialchars($appointment_id) ?></p>
    <p><strong>Doctor ID:</strong> <?= htmlspecialchars($doctor_id) ?></p>
    <p><strong>Doctor Name:</strong> <?= htmlspecialchars($doctor_name) ?></p>
    <p><strong>Doctor's Fee:</strong> LKR<?= number_format($doctor_fee, 2) ?></p>

    <form class="form-container" action="payment_receipt.php" method="post">
        <input type="hidden" name="appointment_id" value="<?= htmlspecialchars($appointment_id) ?>">
        <input type="hidden" name="doctor_id" value="<?= htmlspecialchars($doctor_id) ?>">
        <input type="hidden" name="amount" value="<?= htmlspecialchars($doctor_fee) ?>">

        <label for="card_name">Cardholder Name:</label>
        <input type="text" name="card_name" required><br>

        <label for="card_number">Card Number:</label>
        <input type="text" name="card_number" id="card_number" maxlength="19" oninput="formatCardNumber()" required placeholder="1234-5678-1234-5678"><br>

        <label for="expiry_date">Expiry Date (MM/YY):</label>
        <input type="text" name="expiry_date" id="expiry_date" maxlength="5" oninput="formatExpiryDate()" required placeholder="MM/YY"><br>

        <label for="cvv">CVV:</label>
        <input type="text" name="cvv" maxlength="3" required placeholder="123"><br>

        <button type="submit">Pay Now</button>
    </form>

    <script>
        // Format the card number with dashes (XXXX-XXXX-XXXX-XXXX)
        function formatCardNumber() {
            let input = document.getElementById('card_number');
            let value = input.value.replace(/\D/g, ''); // Remove all non-digit characters
            let formattedValue = '';

            for (let i = 0; i < value.length; i++) {
                if (i > 0 && i % 4 === 0) {
                    formattedValue += '-';
                }
                formattedValue += value[i];
            }

            input.value = formattedValue.substring(0, 19); // Max 19 characters (16 digits + 3 dashes)
        }

        // Format the expiry date with a slash (MM/YY)
        function formatExpiryDate() {
            let input = document.getElementById('expiry_date');
            let value = input.value.replace(/\D/g, ''); // Remove all non-digit characters

            if (value.length > 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }

            input.value = value.substring(0, 5); // Limit input length to 5 characters
        }
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Payment Receipt</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
      padding: 20px;
      background: #f5f5f5;
    }

    .receipt {
      width: 400px;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin: auto;
    }

    .receipt h2 {
      text-align: center;
      margin-bottom: 10px;
    }

    .receipt p {
      margin: 5px 0;
    }

    .details {
      border-top: 2px dashed #ccc;
      border-bottom: 2px dashed #ccc;
      padding: 10px 0;
      margin: 10px 0;
    }

    .total {
      font-size: 18px;
      font-weight: bold;
      text-align: right;
    }

    .button-group {
      display: flex;
      gap: 10px;
      margin-top: 15px;
    }

    .button-group button {
      flex: 1;
      padding: 10px;
      background: #007BFF;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
    }

    .button-group button:hover {
      background-color: #0056b3;
    }

    /* Hide buttons in print mode */
    @media print {
      .button-group {
        display: none;
      }
    }
  </style>
</head>
<body>

  <div class="receipt">
    <h2>Care Compass Hospitals</h2>
    <p>Date: <span id="date"></span></p>
    <p>Receipt No: <strong></strong></p>
    <p>Patient Name: <strong></strong></p>
    <p>Service: <strong>General Check-up</strong></p>

    <div class="details">
      <p>Consultation Fee: </p>
      <p>Lab Tests: </p>
      <p>Medication: </p>
    </div>

    <p class="total">Total</p>

    <div class="button-group">
      <button onclick="window.print()">Print Receipt</button>
      <button onclick="window.location.href='index_logged_in.php'">Go to Home</button>
    </div>
  </div>

  <script>
    // Display current date
    document.getElementById("date").innerText = new Date().toLocaleDateString();
  </script>

</body>
</html>

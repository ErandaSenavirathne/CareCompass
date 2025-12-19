
<?php
session_start();
$isLoggedIn = isset($_SESSION['email']);

include 'dbconnect.php';


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Admin User | Care Compass</title>
  <link rel="stylesheet" href="edit_admin_users.css">
</head>
<body>
  <header>
    <div class="logo">
      <img src="images/logo.png" alt="Care Compass Logo">
      <h1>Care Compass Hospitals</h1>
    </div>
    <nav>
      <ul>
        <li><a href="admin_dashboard.php">Dashboard</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>
  
  <main>
    <div class="form-container">
      <h2>Edit Admin User</h2>
      <form action="edit_admin_process.php" method="post">
        <!-- Admin ID (read-only) -->
        <div class="form-group">
          <label for="admin_id">Admin ID</label>
          <input type="text" id="admin_id" name="admin_id">
        </div>
        <!-- Email -->
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" required>
        </div>
        <!-- Password -->
        <div class="form-group">
          <label for="password">New Password</label>
          <input type="password" id="password" name="password" placeholder="Enter new password">
        </div>
        <!-- Confirm Password -->
        <div class="form-group">
          <label for="confirm_password">Confirm New Password</label>
          <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter new password">
        </div>
        <!-- Submit Button -->
        <div class="button-group">
          <button type="submit">Save Changes</button>
          <a href="admin_dashboard.php" class="cancel-btn">Cancel</a>
        </div>
      </form>
    </div>
  </main>
  
  <footer>
    <div class="footer-container">
      <p>© 2025 Care Compass Hospitals | All Rights Reserved</p>
    </div>
  </footer>
</body>
</html>

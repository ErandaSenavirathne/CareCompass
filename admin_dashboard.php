<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | Care Compass Hospitals</title>
  <link rel="stylesheet" href="admin_dashboard.css">
</head>
<body>
  <!-- Header -->
  <header>
    <div class="logo">
      <img src="images/logo.png" alt="Care Compass Logo">
      <h1>Care Compass Hospitals - Admin Dashboard</h1>
    </div>
    <nav>
      <ul class="nav-links">
        <li><a href="admin_dashboard.html" class="active">Dashboard</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <!-- Admin Container -->
  <div class="admin-container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <ul>
        <li><a href="add_admin_users.php">Add/delete admin Users</a></li>
        <li><a href="edit_admin_users.php">Edit admin Users</a></li>
        <li><a href="manage_patient_users.php">Manage patient Users</a></li>
        <li><a href="admin_view_queries.php">View Queries</a></li>
        <li><a href="admin_view_feedback.php">View Feedback</a></li>
        <li><a href="upload_test_reports.php">Upload test Reports</a></li>
      </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <h2>Welcome, Admin!</h2>
      <p>Select an option from the sidebar to manage users, view queries, or view feedback,upload test reports.</p>
      <!-- Additional dynamic content can be placed here -->
    </main>
  </div>

  <!-- Footer -->
  <footer>
    <div class="footer-container">
      <p>&copy; 2025 Care Compass Hospitals. All Rights Reserved.</p>
    </div>
  </footer>
</body>
</html>

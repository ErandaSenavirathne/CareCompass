<?php
$servername = "localhost";
$username = "root"; // Change this if using a different database user
$password = ""; // Update if you have a database password
$database = "carecompass";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ADD ADMIN USER
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_admin'])) {
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Secure password hashing

    $sql = "INSERT INTO admins (email, password) VALUES ('$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Admin added successfully'); window.location.href='add_admin_users.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// DELETE ADMIN USER
if (isset($_GET['delete'])) {
    $admin_id = $_GET['delete'];

    $sql = "DELETE FROM admins WHERE admin_id = $admin_id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Admin deleted successfully'); window.location.href='add_admin_users.php';</script>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Management | Care Compass</title>
    <link rel="stylesheet" href="add_admin_users.css">
</head>
<body>

    <!-- Header -->
    <header>
        <div class="container header-container">
            <h1>Care compass Hospitals</h1>
            <nav>
                <ul class="nav-links">
                    <li><a href="admin_dashboard.php">Dashboard</a></li>
                    <li><a href="add_admin_userst.php" class="active">Add Admin Users</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Container -->
    <div class="container">
        <h2>Add Admin User</h2>

        <!-- Admin Form -->
        <form action="" method="POST">
            <label for="email">Email:</label>
            <input type="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" name="password" required>

            <button type="submit" name="add_admin" class="btn save-btn">Add Admin</button>
        </form>

        <h2>Admin Users</h2>

        <!-- Admin Users Table -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM admins";
                $result = $conn->query($sql);

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>" . $row['admin_id'] . "</td>
                        <td>" . $row['email'] . "</td>
                        <td>
                            <a href='add_admin_users.php?delete=" . $row['admin_id'] . "' class='btn delete-btn' onclick='return confirm(\"Are you sure you want to delete this admin?\");'>Delete</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <footer>
        <p>© 2025 Care Compass Hospitals | All Rights Reserved</p>
    </footer>

</body>
</html>

<?php
$conn->close();
?>

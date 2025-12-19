// Simulated user data
const users = [
    {
        username: "patient123",
        password: "password123",
        role: "patient"
    },
    {
        username: "staff123",
        password: "password123",
        role: "staff"
    },
    {
        username: "admin123",
        password: "password123",
        role: "admin"
    }
];

// Handle login form submission
document.getElementById('loginForm').addEventListener('submit', function (event) {
    event.preventDefault();

    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();
    const loginError = document.getElementById('loginError');

    // Check if the user exists
    const user = users.find(user => user.username === username && user.password === password);

    if (user && user.role === "patient") {
        // Redirect to the patient dashboard
        window.location.href = "patient_dashboard.html";
    } else {
        // Show error message
        loginError.style.display = "block";
    }
});


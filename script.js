function scrollToSection(sectionId) {
    const section = document.getElementById(sectionId);
    section.scrollIntoView({ behavior: 'smooth' });
}
document.getElementById('registrationForm').addEventListener('submit', function (event) {
    event.preventDefault();

    // Get form values
    const fullName = document.getElementById('fullName').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    const service = document.getElementById('service').value;

    // Basic validation
    if (!fullName || !email || !phone || !service) {
        alert('Please fill in all fields.');
        return;
    }

    // Display success message
    const message = document.getElementById('registrationMessage');
    message.textContent = `Thank you, ${fullName}! Your registration for ${service} is successful.`;
    message.style.display = 'block';

    // Reset the form
    document.getElementById('registrationForm').reset();
});


document.getElementById('loginButton').addEventListener('click', function () {
    window.location.href = 'login.html'; // Redirects to the login page
});
document.getElementById('loginForm').addEventListener('submit', function (event) {
    event.preventDefault();

    // Get form values
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    const userType = document.getElementById('userType').value;

    // Simple validation logic (replace with backend authentication)
    if (username === 'admin' && password === 'admin123' && userType === 'Administrator') {
        alert('Welcome, Administrator!');
        window.location.href = 'admin-dashboard.html'; // Navigate to admin dashboard
    } else if (username === 'staff' && password === 'staff123' && userType === 'Hospital Staff') {
        alert('Welcome, Hospital Staff!');
        window.location.href = 'staff-dashboard.html'; // Navigate to staff dashboard
    } else if (username === 'patient' && password === 'patient123' && userType === 'Patient') {
        alert('Welcome, Patient!');
        window.location.href = 'patient-dashboard.html'; // Navigate to patient dashboard
    } else {
        alert('Invalid credentials. Please try again.');
    }
});


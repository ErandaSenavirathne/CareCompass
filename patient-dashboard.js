// Tab Navigation
const medicalRecordsBtn = document.getElementById('medicalRecordsBtn');
const appointmentBtn = document.getElementById('appointmentBtn');
const queryBtn = document.getElementById('queryBtn');
const billingBtn = document.getElementById('billingBtn');

const medicalRecordsSection = document.getElementById('medicalRecordsSection');
const appointmentSection = document.getElementById('appointmentSection');
const querySection = document.getElementById('querySection');
const billingSection = document.getElementById('billingSection');

function showSection(sectionToShow) {
    medicalRecordsSection.style.display = 'none';
    appointmentSection.style.display = 'none';
    querySection.style.display = 'none';
    billingSection.style.display = 'none';

    sectionToShow.style.display = 'block';
}

medicalRecordsBtn.addEventListener('click', () => showSection(medicalRecordsSection));
appointmentBtn.addEventListener('click', () => showSection(appointmentSection));
queryBtn.addEventListener('click', () => showSection(querySection));
billingBtn.addEventListener('click', () => showSection(billingSection));

// Appointment Scheduling
document.getElementById('appointmentForm').addEventListener('submit', function (event) {
    event.preventDefault();
    const doctor = document.getElementById('doctor').value;
    const date = document.getElementById('appointmentDate').value;

    const confirmation = document.getElementById('appointmentConfirmation');
    confirmation.textContent = `Appointment scheduled with ${doctor} on ${date}.`;
    confirmation.style.display = 'block';
    this.reset();
});

// Submit Query
document.getElementById('queryForm').addEventListener('submit', function (event) {
    event.preventDefault();
    const type = document.getElementById('queryType').value;
    const message = document.getElementById('queryMessage').value;

    const confirmation = document.getElementById('queryConfirmation');
    confirmation.textContent = `Query submitted: ${type}. We will get back to you soon.`;
    confirmation.style.display = 'block';
    this.reset();
});

// Online Bill Payment
document.getElementById('billingForm').addEventListener('submit', function (event) {
    event.preventDefault();
    const amount = document.getElementById('billAmount').value;
    const method = document.getElementById('paymentMethod').value;

    const confirmation = document.getElementById('paymentConfirmation');
    confirmation.textContent = `Payment of $${amount} made via ${method}. Thank you!`;
    confirmation.style.display = 'block';
    this.reset();
});


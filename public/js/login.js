// LOGIN / REGISTER TAB SWITCHING
const loginTab = document.getElementById('loginTab');
const registerTab = document.getElementById('registerTab');

const loginSection = document.getElementById('loginSection');
const registerSection = document.getElementById('registerSection');

function showLogin() {
    loginSection.hidden = false;
    registerSection.hidden = true;

    loginTab.classList.add('active-tab');
    registerTab.classList.remove('active-tab');
}

function showRegister() {
    loginSection.hidden = true;
    registerSection.hidden = false;

    registerTab.classList.add('active-tab');
    loginTab.classList.remove('active-tab');
}

loginTab.addEventListener('click', showLogin);
registerTab.addEventListener('click', showRegister);

document.getElementById('registerLink').addEventListener('click', function (e) {
    e.preventDefault();
    showRegister();
});

document.getElementById('loginLink').addEventListener('click', function (e) {
    e.preventDefault();
    showLogin();
});

// PASSWORD VISIBILITY
function togglePasswordVisibility(button, input) {
    const isPassword = input.type === 'password';

    input.type = isPassword ? 'text' : 'password';

    if (isPassword) {
        button.innerHTML = `
            <svg viewBox="0 0 24 24">
                <path d="M3 3l18 18"/>
                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a13 13 0 0 1-3 3.8"/>
                <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7a10 10 0 0 0 4-.8"/>
            </svg>
        `;

        button.setAttribute('aria-label', 'Hide password');
    } else {
        button.innerHTML = `
            <svg viewBox="0 0 24 24">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
        `;

        button.setAttribute('aria-label', 'Show password');
    }
}

// LOGIN PASSWORD
const loginPasswordButton = document.getElementById('togglePassword');
const loginPasswordInput = document.getElementById('password');

loginPasswordButton.addEventListener('click', function () {
    togglePasswordVisibility(this, loginPasswordInput);
});

// REGISTRATION PASSWORDS
document.querySelectorAll('.password-toggle').forEach(button => {
    const input = document.getElementById(button.dataset.target);

    button.addEventListener('click', function () {
        togglePasswordVisibility(this, input);
    });
});
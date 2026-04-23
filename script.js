const wrapper = document.querySelector('.wrapper');
const loginLink = document.querySelector('.login-link'); // Link kembali ke login
const registerLink = document.querySelector('.register-link'); // Link ke register
const btnPopup = document.querySelector('.btnLogin-popup');
const iconClose = document.querySelector('.icon-close');

// Klik "Register" di form Login -> Wrapper geser
registerLink.addEventListener('click', () => {
    wrapper.classList.add('active');
});

// Klik "Login" di form Register -> Wrapper balik lagi
loginLink.addEventListener('click', () => {
    wrapper.classList.remove('active');
});

// Buka Pop-up
btnPopup.addEventListener('click', () => {
    wrapper.classList.add('active-popup');
});

// Tutup Pop-up
iconClose.addEventListener('click', () => {
    wrapper.classList.remove('active-popup');
});
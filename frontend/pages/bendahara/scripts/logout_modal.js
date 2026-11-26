const openLogoutModal = document.getElementById('logoutModal');
const modal_logout_container = document.getElementById('modal-logout-container');
const yesLogoutModal = document.getElementById('btnLogout');
const closeLogoutModal = document.getElementById('closeLogoutModal');

openLogoutModal.addEventListener('click', () => {
    modal_logout_container.classList.add('show');
});

yesLogoutModal.addEventListener('click', () => {
    window.location.href = '/kas-kelas/backend/auth/logout.php';
});

closeLogoutModal.addEventListener('click', () => {
    modal_logout_container.classList.remove('show');
});
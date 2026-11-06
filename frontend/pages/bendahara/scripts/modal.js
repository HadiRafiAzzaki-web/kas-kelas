const modal = document.getElementById('modal-container');
const openButtons = document.querySelectorAll('.open-modal');
const closeButton = document.getElementById('closeModal');

openButtons.forEach(button => {
    button.addEventListener('click', () => {
        modal.classList.add('show');
    });
});

closeButton.addEventListener('click', () => {
    modal.classList.remove('show');
});

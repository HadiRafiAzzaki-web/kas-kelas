document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
        const currentList = button.parentElement;

        document.querySelectorAll('.faq-list').forEach(list => {
            if (list != currentList) {
                list.classList.remove('active');
            }
        });
        currentList.classList.toggle('active');
    });
});
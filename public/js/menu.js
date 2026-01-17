document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('menu-toggle');
    const menu = document.getElementById('nav-links');

    toggle.addEventListener('click', () => {
        menu.classList.toggle('show');
    });
});

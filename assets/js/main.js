document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.getElementById('menuToggle');
    const primaryNav = document.getElementById('primaryNav');

    if (menuToggle && primaryNav) {
        menuToggle.addEventListener('click', () => {
            const isOpen = primaryNav.classList.toggle('is-open');
            menuToggle.setAttribute('aria-expanded', String(isOpen));
        });
    }

    // Dropdown klik support (mobile & keyboard)
    const dropdownParents = document.querySelectorAll('.menu-item-has-children > a');
    dropdownParents.forEach((link) => {
        link.addEventListener('click', (event) => {
            if (window.innerWidth <= 992) {
                event.preventDefault();
                link.parentElement.classList.toggle('is-open');
            }
        });
    });
});
const header = document.querySelector('.site-header');
const menuButton = document.querySelector('.menu-toggle');
const mainNav = document.querySelector('.main-nav');

if (header && menuButton && mainNav) {
    const setMenuOpen = (isOpen) => {
        mainNav.classList.toggle('is-open', isOpen);
        menuButton.setAttribute('aria-expanded', String(isOpen));
    };

    setMenuOpen(false);
    header.classList.add('menu-ready');

    menuButton.addEventListener('click', () => {
        setMenuOpen(menuButton.getAttribute('aria-expanded') !== 'true');
    });

    mainNav.querySelectorAll('a').forEach((link) => {
        const currentPage = window.location.pathname.split('/').pop() || 'index.php';
        const linkPage = link.getAttribute('href');
        const isCurrent = linkPage === currentPage || (currentPage === 'index.php' && linkPage === 'index.html');

        if (isCurrent) {
            link.setAttribute('aria-current', 'page');
        } else {
            link.removeAttribute('aria-current');
        }

        link.addEventListener('click', () => setMenuOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') setMenuOpen(false);
    });

    window.matchMedia('(min-width: 1024px)').addEventListener('change', () => setMenuOpen(false));
}

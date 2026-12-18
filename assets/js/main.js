const header = document.querySelector('.site-header');
const menuButton = document.querySelector('.menu-toggle');
const mainNav = document.querySelector('.main-nav');

if (header && menuButton && mainNav) {
    const setMenuOpen = (isOpen) => {
        mainNav.classList.toggle('is-open', isOpen);
        menuButton.setAttribute('aria-expanded', String(isOpen));
        menuButton.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
    };

    menuButton.setAttribute('aria-controls', mainNav.id);
    setMenuOpen(false);
    header.classList.add('menu-ready');

    menuButton.addEventListener('click', () => {
        setMenuOpen(menuButton.getAttribute('aria-expanded') !== 'true');
    });

    mainNav.querySelectorAll('a').forEach((link) => {
        const currentPage = window.location.pathname.split('/').pop() || 'index.php';
        const linkPage = link.getAttribute('href');
        if (linkPage === currentPage || (currentPage === 'index.php' && linkPage === 'index.html')) {
            link.setAttribute('aria-current', 'page');
        } else {
            link.removeAttribute('aria-current');
        }
        link.addEventListener('click', () => setMenuOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menuButton.getAttribute('aria-expanded') === 'true') {
            setMenuOpen(false);
            menuButton.focus();
        }
    });

    window.matchMedia('(min-width: 1024px)').addEventListener('change', () => setMenuOpen(false));
}

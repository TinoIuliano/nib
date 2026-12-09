import './ride-map.js';
import './emoji-picker.js';
import './guida-sito.js';
import './calendario.js';
import './condividi.js';
import './cookie-consent.js';
import './scroll-messaggi.js';
import './foto-profilo.js';

const header = document.querySelector('[data-site-header]');
const menuButton = document.querySelector('[data-menu-toggle]');
const navigation = document.querySelector('[data-navigation]');
const infoButton = document.querySelector('[data-info-toggle]');

if (header && menuButton && navigation) {
    const isOpen = () => header.hasAttribute('data-menu-open') || header.hasAttribute('data-info-open');

    // Un solo menu aperto alla volta: «main», «info» oppure null per chiudere tutto.
    const setOpen = (which, restoreFocus = false) => {
        const opener = header.hasAttribute('data-info-open') ? infoButton : menuButton;
        header.toggleAttribute('data-menu-open', which === 'main');
        menuButton.setAttribute('aria-expanded', String(which === 'main'));
        header.toggleAttribute('data-info-open', which === 'info');
        infoButton?.setAttribute('aria-expanded', String(which === 'info'));
        if (restoreFocus && which === null) {
            opener.focus();
        }
    };

    // Il segnalatore resta attivo finché il menu non viene aperto, ad ogni nuova visita (sessione del browser)
    const hintKey = 'menu-usato';
    let hintSeen = false;
    try {
        hintSeen = sessionStorage.getItem(hintKey) === '1';
    } catch {}
    if (!hintSeen) {
        const logo = document.querySelector('.home-logo');
        menuButton.classList.add('is-hint');
        logo?.classList.add('is-hint');
        menuButton.addEventListener('click', () => {
            menuButton.classList.remove('is-hint');
            logo?.classList.remove('is-hint');
            try {
                sessionStorage.setItem(hintKey, '1');
            } catch {}
        }, { once: true });
    }

    menuButton.addEventListener('click', () => setOpen(header.hasAttribute('data-menu-open') ? null : 'main'));
    infoButton?.addEventListener('click', () => setOpen(header.hasAttribute('data-info-open') ? null : 'info'));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen()) {
            setOpen(null, true);
        }
    });

    document.addEventListener('click', (event) => {
        if (event.target instanceof Node && !header.contains(event.target)) {
            setOpen(null);
        }
    });

    document.documentElement.classList.add('menu-ready');
}

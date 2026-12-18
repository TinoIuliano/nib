import './ride-map.js';
import './emoji-picker.js';
import './guida-sito.js';
import './calendario.js';
import './condividi.js';
import './cookie-consent.js';
import './scroll-messaggi.js';
import './foto-profilo.js';

// Il pulsante «Indietro» torna alla pagina precedente del sito; se non c'è (es. link diretto) segue il suo indirizzo di riserva.
document.addEventListener('click', (event) => {
    const link = event.target instanceof Element ? event.target.closest('[data-indietro]') : null;
    if (!link || event.metaKey || event.ctrlKey || event.shiftKey || event.button !== 0) {
        return;
    }

    let sameSite = false;
    try {
        sameSite = document.referrer !== '' && new URL(document.referrer).origin === window.location.origin;
    } catch {}

    if (sameSite && window.history.length > 1) {
        event.preventDefault();
        window.history.back();
    }
});

// Tessera CSI: il pulsante gira la tessera tra fronte e retro
document.addEventListener('click', (event) => {
    const button = event.target instanceof Element ? event.target.closest('[data-csi-flip]') : null;
    const card = document.querySelector('[data-csi-card]');
    if (!button || !card) {
        return;
    }

    const flipped = card.classList.toggle('is-flipped');
    button.setAttribute('aria-pressed', String(flipped));
    card.querySelector('[data-csi-face="fronte"]')?.setAttribute('aria-hidden', String(flipped));
    card.querySelector('[data-csi-face="retro"]')?.setAttribute('aria-hidden', String(!flipped));
});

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

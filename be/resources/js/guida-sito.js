// Invito alla guida dopo 5 secondi e tour a passi. Unica memoria: sessionStorage «guida-sito» (solo per la visita).
const root = document.querySelector('[data-guide]');

if (root) {
    const KEY = 'guida-sito';
    // Ogni zona (sito, home, area personale) ha il proprio invito: la memoria è un elenco nella stessa chiave
    const ZONE = root.dataset.zone || 'sito';
    const DELAY_MS = 5000;
    const invite = root.querySelector('[data-guide-invite]');
    const card = root.querySelector('[data-guide-card]');
    const spot = root.querySelector('[data-guide-spot]');
    const counter = root.querySelector('[data-guide-counter]');
    const title = root.querySelector('[data-guide-title]');
    const text = root.querySelector('[data-guide-text]');
    const prevButton = root.querySelector('[data-guide-prev]');
    const nextButton = root.querySelector('[data-guide-next]');
    const labels = root.dataset;
    const header = document.querySelector('[data-site-header]');
    const menuButton = document.querySelector('[data-menu-toggle]');
    const infoButton = document.querySelector('[data-info-toggle]');
    const allSteps = JSON.parse(labels.steps);
    let steps = [];
    let index = 0;
    let running = false;

    const answeredZones = () => {
        try {
            return (sessionStorage.getItem(KEY) || '').split(',').map((zone) => (zone === '1' ? 'sito' : zone));
        } catch {
            return [];
        }
    };
    const remember = () => {
        try {
            sessionStorage.setItem(KEY, [...new Set([...answeredZones(), ZONE])].join(','));
        } catch {}
    };
    const alreadyAnswered = () => answeredZones().includes(ZONE);

    const isVisible = (element) => element && element.getClientRects().length > 0;

    // Porta il menu nello stato richiesto dal passo usando i suoi stessi pulsanti
    const setMenu = (state) => {
        if (!header || !menuButton) {
            return;
        }
        if (state === 'open' && !header.hasAttribute('data-menu-open')) {
            menuButton.click();
        } else if (state === 'closed') {
            if (header.hasAttribute('data-menu-open')) {
                menuButton.click();
            } else if (header.hasAttribute('data-info-open')) {
                infoButton?.click();
            }
        }
    };

    const place = () => {
        const target = steps[index] && document.querySelector(steps[index].selector);
        if (!running || !isVisible(target)) {
            return;
        }
        const rect = target.getBoundingClientRect();
        const pad = 6;
        spot.style.top = `${rect.top - pad}px`;
        spot.style.left = `${rect.left - pad}px`;
        spot.style.width = `${rect.width + pad * 2}px`;
        spot.style.height = `${rect.height + pad * 2}px`;
        // La scheda sta nella metà dello schermo opposta all'elemento, per non coprirlo
        const inLowerHalf = rect.top + rect.height / 2 > window.innerHeight / 2;
        card.classList.toggle('is-top', inLowerHalf);
    };

    const render = () => {
        const step = steps[index];
        setMenu(step.menu);
        const target = document.querySelector(step.selector);
        target.scrollIntoView({ block: 'center', inline: 'nearest', behavior: 'auto' });
        spot.hidden = false;
        card.hidden = false;
        counter.textContent = labels.labelStep.replace(':current', index + 1).replace(':total', steps.length);
        title.textContent = step.title;
        text.textContent = step.text;
        prevButton.hidden = index === 0;
        nextButton.textContent = index === steps.length - 1 ? labels.labelDone : labels.labelNext;
        place();
        nextButton.focus({ preventScroll: true });
    };

    const stop = () => {
        running = false;
        spot.hidden = true;
        card.hidden = true;
        setMenu('closed');
    };

    const go = (delta) => {
        const next = index + delta;
        if (next >= steps.length) {
            stop();
            return;
        }
        index = Math.max(0, next);
        render();
    };

    const start = () => {
        invite.hidden = true;
        // Restano i soli passi il cui elemento esiste ed è visibile (con il menu nello stato richiesto)
        steps = allSteps.filter((step) => {
            setMenu(step.menu);
            return isVisible(document.querySelector(step.selector));
        });
        setMenu('closed');
        if (!steps.length) {
            return;
        }
        index = 0;
        running = true;
        render();
    };

    const showInvite = () => {
        if (running || alreadyAnswered()) {
            return;
        }
        remember();
        invite.hidden = false;
        invite.querySelector('[data-guide-start]').focus({ preventScroll: true });
    };

    root.hidden = false;
    root.querySelector('[data-guide-start]').addEventListener('click', start);
    root.querySelector('[data-guide-decline]').addEventListener('click', () => (invite.hidden = true));
    root.querySelector('[data-guide-skip]').addEventListener('click', stop);
    prevButton.addEventListener('click', () => go(-1));
    nextButton.addEventListener('click', () => go(1));

    // I clic nella scheda non devono chiudere il menu aperto dal passo corrente
    card.addEventListener('click', (event) => event.stopPropagation());

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            if (running) {
                stop();
            } else if (!invite.hidden) {
                invite.hidden = true;
            }
        }
    });
    window.addEventListener('resize', place);
    window.addEventListener('scroll', place, { passive: true });

    const opener = document.querySelector('[data-guide-open]');
    if (opener) {
        opener.hidden = false;
        opener.addEventListener('click', () => {
            remember();
            start();
        });
    }

    if (root.dataset.auto === '1' && !alreadyAnswered()) {
        window.setTimeout(showInvite, DELAY_MS);
    }
}

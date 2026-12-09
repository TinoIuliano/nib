// Dopo l'invio di un form porta in vista il primo messaggio (errore di validazione o esito).
const SELECTOR = 'main [role="alert"], main [role="status"]:not(.sr-only), main .text-red-600';
const FLAG = 'scroll-messaggio';
let submitted = false;

const firstMessage = () => [...document.querySelectorAll(SELECTOR)]
    .find((element) => element.textContent.trim() !== '' && element.getClientRects().length > 0);

const reveal = () => {
    const message = firstMessage();
    if (!message) {
        return;
    }

    const rect = message.getBoundingClientRect();
    if (rect.top < 0 || rect.bottom > window.innerHeight) {
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        message.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'center' });
    }

    if (message.matches('.text-red-600, [role="alert"]')) {
        message.setAttribute('tabindex', '-1');
        message.focus({ preventScroll: true });
    }
};

const afterUpdate = () => {
    if (!submitted) {
        return;
    }
    submitted = false;
    try {
        sessionStorage.removeItem(FLAG);
    } catch {}
    // Attende che Livewire abbia aggiornato il DOM
    setTimeout(reveal, 80);
};

document.addEventListener('submit', (event) => {
    if (event.target instanceof HTMLFormElement && !event.target.matches('[role="search"], [data-no-scroll]')) {
        submitted = true;
        try {
            sessionStorage.setItem(FLAG, '1');
        } catch {}
    }
}, true);

const hookLivewire = () => {
    window.Livewire.hook('commit', ({ succeed, fail }) => {
        // Con un redirect la pagina si ricarica: la gestisce afterLoad
        succeed(({ effects }) => {
            if (!effects?.redirect) {
                afterUpdate();
            }
        });
        fail(afterUpdate);
    });
};

if (window.Livewire) {
    hookLivewire();
} else {
    document.addEventListener('livewire:init', hookLivewire);
}

// Invio con ricarica completa della pagina (es. redirect con messaggio)
const afterLoad = () => {
    let pending = false;
    try {
        pending = sessionStorage.getItem(FLAG) === '1';
        sessionStorage.removeItem(FLAG);
    } catch {}
    if (pending && !submitted) {
        setTimeout(reveal, 80);
    }
};

document.addEventListener('DOMContentLoaded', afterLoad);
document.addEventListener('livewire:navigated', afterLoad);

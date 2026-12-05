// Ricerca nei calendari eventi/gare: filtra le schede e nasconde le regioni senza risultati
const normalizza = (testo) => testo.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();

document.querySelectorAll('[data-calendar]').forEach((root) => {
    const campo = root.querySelector('[data-cal-search]');
    const voci = [...root.querySelectorAll('[data-cal-item]')];
    const regioni = [...root.querySelectorAll('[data-cal-region]')];
    const conteggio = root.querySelector('[data-cal-count]');
    const vuoto = root.querySelector('[data-cal-empty]');

    if (!campo) {
        return;
    }

    const aggiorna = () => {
        const chiavi = normalizza(campo.value).split(/\s+/).filter(Boolean);
        let visibili = 0;

        voci.forEach((voce) => {
            const testo = voce.dataset.search;
            const trovata = chiavi.every((chiave) => testo.includes(chiave));
            voce.hidden = !trovata;
            visibili += trovata ? 1 : 0;
        });

        regioni.forEach((regione) => {
            regione.hidden = regione.querySelectorAll('[data-cal-item]:not([hidden])').length === 0;
        });

        if (conteggio) {
            conteggio.textContent = String(visibili);
        }

        if (vuoto) {
            vuoto.hidden = visibili !== 0;
        }
    };

    campo.addEventListener('input', aggiorna);
    campo.closest('form')?.addEventListener('submit', (evento) => evento.preventDefault());
});

// Foto profilo a tutto schermo: ogni elemento con data-foto-intera apre la foto originale, intera.
const dialog = document.querySelector('[data-foto-dialog]');

if (dialog) {
    const image = dialog.querySelector('img');

    document.addEventListener('click', (event) => {
        const trigger = event.target instanceof Element ? event.target.closest('[data-foto-intera]') : null;
        if (!trigger) {
            return;
        }
        image.src = trigger.dataset.fotoIntera;
        image.alt = trigger.dataset.fotoAlt ?? '';
        dialog.showModal();
    });

    // Clic fuori dalla foto (sullo sfondo) o sul pulsante di chiusura
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog || event.target.closest('[data-foto-chiudi]')) {
            dialog.close();
        }
    });

    dialog.addEventListener('close', () => image.removeAttribute('src'));
}

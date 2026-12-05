(() => {
    const root = document.documentElement;
    let preference = null;

    try {
        preference = window.localStorage.getItem('nib-theme');
    } catch (error) {
        console.warn('Impossibile leggere la preferenza del tema.', error);
    }

    const applyTheme = () => {
        const dark = preference !== 'light';
        root.classList.toggle('dark', dark);
        document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
            const label = dark ? button.dataset.labelToLight : button.dataset.labelToDark;
            if (label) {
                button.setAttribute('aria-label', label);
                button.setAttribute('title', label);
            }
        });
    };

    applyTheme();
    // Classi impostate subito (prima del primo rendering) per evitare spostamenti del layout quando compaiono i controlli dell'header
    root.classList.add('theme-ready', 'menu-ready');
    document.addEventListener('DOMContentLoaded', applyTheme);
    window.addEventListener('storage', (event) => {
        if (event.key === 'nib-theme' || event.key === null) {
            preference = event.newValue;
            applyTheme();
        }
    });

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element) || !event.target.closest('[data-theme-toggle]')) {
            return;
        }

        preference = root.classList.contains('dark') ? 'light' : 'dark';
        applyTheme();

        try {
            window.localStorage.setItem('nib-theme', preference);
        } catch (error) {
            console.warn('Impossibile salvare la preferenza del tema.', error);
            const status = document.querySelector('[data-theme-status]');
            if (status) {
                status.textContent = 'Il tema è stato cambiato, ma la preferenza non può essere salvata in questo browser.';
            }
        }
    });
})();

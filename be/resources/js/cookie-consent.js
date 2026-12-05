// Consenso ai cookie di misurazione (Google Tag Manager): nessuno script di terze parti parte prima dell'accettazione.
const banner = document.querySelector('[data-cookie-banner]');

if (banner) {
    const storageKey = 'nib-consenso';
    const validityMs = 1000 * 60 * 60 * 24 * 182; // il consenso (o il rifiuto) viene richiesto di nuovo dopo circa 6 mesi
    const gtmId = banner.dataset.gtmId;

    const readChoice = () => {
        try {
            const saved = JSON.parse(localStorage.getItem(storageKey));
            if (saved && ['granted', 'denied'].includes(saved.value) && Date.now() - saved.at < validityMs) {
                return saved.value;
            }
        } catch {}
        return null;
    };

    const saveChoice = (value) => {
        try {
            localStorage.setItem(storageKey, JSON.stringify({ value, at: Date.now() }));
        } catch {}
    };

    const loadGtm = () => {
        if (window.gtmLoaded || !/^GTM-[A-Z0-9]+$/.test(gtmId)) {
            return;
        }
        window.gtmLoaded = true;
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({ 'gtm.start': Date.now(), event: 'gtm.js' });
        const script = document.createElement('script');
        script.async = true;
        script.src = `https://www.googletagmanager.com/gtm.js?id=${encodeURIComponent(gtmId)}`;
        document.head.prepend(script);
    };

    // Alla revoca elimina i cookie di Google (_ga*, _gid, _gat*) del dominio e ricarica la pagina senza GTM.
    const clearGoogleCookies = () => {
        const host = location.hostname.split('.');
        const domains = [location.hostname, ...host.slice(1).map((_, i) => `.${host.slice(i + 1).join('.')}`)];
        document.cookie.split(';').map((c) => c.split('=')[0].trim()).filter((name) => /^(_ga|_gid|_gat|_gcl)/.test(name)).forEach((name) => {
            domains.forEach((domain) => {
                document.cookie = `${name}=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/; domain=${domain}`;
            });
            document.cookie = `${name}=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/`;
        });
    };

    const choice = readChoice();
    if (choice === 'granted') {
        loadGtm();
    } else if (choice === null) {
        banner.hidden = false;
    }

    banner.querySelectorAll('[data-cookie-choice]').forEach((button) => button.addEventListener('click', () => {
        const value = button.dataset.cookieChoice;
        const wasGranted = window.gtmLoaded === true;
        saveChoice(value);
        banner.hidden = true;
        if (value === 'granted') {
            loadGtm();
        } else if (wasGranted) {
            clearGoogleCookies();
            location.reload();
        }
    }));

    document.querySelectorAll('[data-cookie-settings]').forEach((link) => link.addEventListener('click', () => {
        banner.hidden = false;
        banner.querySelector('[data-cookie-choice]').focus();
    }));
}

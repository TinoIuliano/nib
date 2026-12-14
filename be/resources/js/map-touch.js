/**
 * Su touch la mappa resta ferma finché non la si tocca: così il dito può scorrere la pagina.
 * Si blocca di nuovo toccando fuori dalla mappa.
 * Restituisce una funzione che indica se la mappa è attualmente bloccata: va registrata dopo
 * eventuali listener 'click' della mappa, così questi vedono lo stato precedente al tocco.
 */
export function bloccaMappaSuTouch(map, container) {
    if (!window.matchMedia('(pointer: coarse)').matches) {
        return () => false;
    }

    let bloccata = true;

    const setInteractive = (active) => {
        bloccata = !active;
        const action = active ? 'enable' : 'disable';
        map.dragging[action]();
        map.touchZoom[action]();
    };

    setInteractive(false);
    map.on('click', () => setInteractive(true));
    document.addEventListener('touchstart', (event) => {
        if (!container.contains(event.target)) {
            setInteractive(false);
        }
    }, { passive: true });

    return () => bloccata;
}

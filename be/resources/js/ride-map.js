import L from 'leaflet';
import { bloccaMappaSuTouch } from './map-touch';

// Napoli e provincia
const NAPOLI = [40.86, 14.4];
const ZOOM_PROVINCIA = 10;

const tiles = () => L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
});

const icon = L.divIcon({ className: 'ride-pin', html: '<span></span>', iconSize: [28, 28], iconAnchor: [14, 28], tooltipAnchor: [0, -30] });

const ROUTE_STYLE = { color: '#e11d48', weight: 4, opacity: 0.85, interactive: false };

// Segnaposto del punto di incontro con etichetta sempre visibile
const meetingMarker = (latlng, options = {}) => L.marker(latlng, { icon, ...options })
    .bindTooltip('Punto di incontro', { permanent: true, direction: 'top', className: 'ride-pin-label' });

window.rideMap = ($wire) => ({
    query: '',
    results: [],
    searching: false,
    message: '',
    map: null,
    marker: null,
    routeLine: null,

    init() {
        const lat = Number($wire.meeting_lat);
        const lng = Number($wire.meeting_lng);
        const hasPoint = $wire.meeting_lat !== null && $wire.meeting_lng !== null && !Number.isNaN(lat) && !Number.isNaN(lng);

        this.map = L.map(this.$refs.map).setView(hasPoint ? [lat, lng] : NAPOLI, hasPoint ? 15 : ZOOM_PROVINCIA);
        tiles().addTo(this.map);
        if (hasPoint) {
            this.marker = meetingMarker([lat, lng]).addTo(this.map);
        }
        let bloccata = () => false;
        this.map.on('click', (event) => {
            // Su touch il primo tap sblocca soltanto la mappa
            if (bloccata()) {
                return;
            }
            this.place(event.latlng);
            // Un punto scelto a mano sulla mappa non è più quello predefinito selezionato
            if ($wire.meeting_point_id) {
                $wire.set('meeting_point_id', '', false);
            }
        });
        bloccata = bloccaMappaSuTouch(this.map, this.$refs.map);
        this.drawRoute($wire.route);
    },

    // Disegna (o cancella, con lista vuota) il percorso GPX nella stessa mappa del punto di incontro
    drawRoute(points) {
        this.routeLine?.remove();
        this.routeLine = null;
        if (!Array.isArray(points) || points.length < 2) {
            return;
        }
        this.routeLine = L.polyline(points, ROUTE_STYLE).addTo(this.map);
        const bounds = this.routeLine.getBounds();
        if (this.marker) {
            bounds.extend(this.marker.getLatLng());
        }
        this.map.fitBounds(bounds, { padding: [30, 30] });
    },

    place(latlng) {
        if (this.marker) {
            this.marker.setLatLng(latlng);
        } else {
            this.marker = meetingMarker(latlng).addTo(this.map);
        }
        $wire.set('meeting_lat', Number(latlng.lat.toFixed(6)), false);
        $wire.set('meeting_lng', Number(latlng.lng.toFixed(6)), false);
    },

    // Posiziona il segnaposto su un punto di incontro predefinito scelto dal menù
    goTo({ lat, lng }) {
        this.place(L.latLng(lat, lng));
        this.map.setView([lat, lng], 16);
        this.results = [];
        this.message = '';
    },

    // Cerca l'indirizzo con Nominatim (OpenStreetMap), dando priorità all'area di Napoli e provincia
    async search() {
        const q = this.query.trim();
        if (q.length < 3) {
            return;
        }
        this.searching = true;
        this.message = '';
        this.results = [];
        try {
            const params = new URLSearchParams({
                format: 'jsonv2',
                limit: '5',
                countrycodes: 'it',
                viewbox: '13.9,41.2,14.9,40.5',
                bounded: '0',
                'accept-language': 'it',
                q,
            });
            const response = await fetch(`https://nominatim.openstreetmap.org/search?${params}`);
            const data = await response.json();
            this.results = data;
            if (data.length === 0) {
                this.message = 'Nessun risultato: prova con un indirizzo più preciso.';
            }
        } catch {
            this.message = 'Ricerca non disponibile: riprova più tardi o usa la mappa.';
        } finally {
            this.searching = false;
        }
    },

    // Avvicina la mappa all'indirizzo scelto; il punto di incontro resta da selezionare toccando la mappa
    go(result) {
        this.map.setView([Number(result.lat), Number(result.lon)], 17);
        this.results = [];
        this.message = 'Ora tocca la mappa sul punto esatto di incontro.';
    },
});

// Mappa del pannello admin: clic sulla mappa o scelta di un indirizzo valorizzano i campi lat/lng del form Filament
window.adminPointMap = ($wire) => ({
    query: '',
    results: [],
    searching: false,
    message: '',
    map: null,
    marker: null,

    init() {
        this.map = L.map(this.$refs.map).setView(NAPOLI, ZOOM_PROVINCIA);
        tiles().addTo(this.map);
        this.syncFromFields(true);
        let bloccata = () => false;
        // Su touch il primo tap sblocca soltanto la mappa
        this.map.on('click', (event) => {
            if (!bloccata()) {
                this.place(event.latlng);
            }
        });
        bloccata = bloccaMappaSuTouch(this.map, this.$refs.map);
        // Se le coordinate vengono digitate a mano, il segnaposto le segue
        $wire.$watch('data.lat', () => this.syncFromFields(false));
        $wire.$watch('data.lng', () => this.syncFromFields(false));
    },

    syncFromFields(center) {
        const lat = parseFloat($wire.data.lat);
        const lng = parseFloat($wire.data.lng);
        if (Number.isNaN(lat) || Number.isNaN(lng) || Math.abs(lat) > 90 || Math.abs(lng) > 180) {
            return;
        }
        this.setMarker(L.latLng(lat, lng));
        if (center) {
            this.map.setView([lat, lng], 16);
        }
    },

    setMarker(latlng) {
        if (this.marker) {
            this.marker.setLatLng(latlng);
        } else {
            this.marker = L.marker(latlng, { icon }).addTo(this.map);
        }
    },

    place(latlng) {
        this.setMarker(latlng);
        $wire.set('data.lat', latlng.lat.toFixed(6), false);
        $wire.set('data.lng', latlng.lng.toFixed(6), false);
    },

    async search() {
        const q = this.query.trim();
        if (q.length < 3) {
            return;
        }
        this.searching = true;
        this.message = '';
        this.results = [];
        try {
            const params = new URLSearchParams({
                format: 'jsonv2',
                limit: '5',
                countrycodes: 'it',
                viewbox: '13.9,41.2,14.9,40.5',
                bounded: '0',
                'accept-language': 'it',
                q,
            });
            const response = await fetch(`https://nominatim.openstreetmap.org/search?${params}`);
            const data = await response.json();
            this.results = data;
            if (data.length === 0) {
                this.message = 'Nessun risultato: prova con un indirizzo più preciso.';
            }
        } catch {
            this.message = 'Ricerca non disponibile: riprova più tardi o usa la mappa.';
        } finally {
            this.searching = false;
        }
    },

    // Posiziona il punto sull'indirizzo scelto; si può affinare cliccando sulla mappa
    go(result) {
        const latlng = L.latLng(Number(result.lat), Number(result.lon));
        this.place(latlng);
        this.map.setView(latlng, 17);
        this.results = [];
        this.message = 'Punto posizionato: se serve, clicca sulla mappa per spostarlo.';
    },
});

// Mappa del solo percorso (pagina «Le tue tracce GPX»)
window.trackPreview = (route) => ({
    init() {
        const map = L.map(this.$el, { scrollWheelZoom: false });
        tiles().addTo(map);
        const line = L.polyline(route, ROUTE_STYLE).addTo(map);
        map.fitBounds(line.getBounds(), { padding: [30, 30] });
        bloccaMappaSuTouch(map, this.$el);
    },
});

window.ridePreview = (lat, lng, route = []) => ({
    init() {
        const map = L.map(this.$el, { scrollWheelZoom: false }).setView([lat, lng], 15);
        tiles().addTo(map);
        const marker = meetingMarker([lat, lng], { interactive: false }).addTo(map);
        if (route.length > 1) {
            const line = L.polyline(route, ROUTE_STYLE).addTo(map);
            map.fitBounds(line.getBounds().extend(marker.getLatLng()), { padding: [30, 30] });
        }
        bloccaMappaSuTouch(map, this.$el);
    },
});

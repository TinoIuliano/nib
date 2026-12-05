import L from 'leaflet';

// Napoli e provincia
const NAPOLI = [40.86, 14.4];
const ZOOM_PROVINCIA = 10;

const tiles = () => L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
});

const icon = L.divIcon({ className: 'ride-pin', html: '<span></span>', iconSize: [28, 28], iconAnchor: [14, 28] });

window.rideMap = ($wire) => ({
    query: '',
    results: [],
    searching: false,
    message: '',
    map: null,
    marker: null,

    init() {
        const lat = Number($wire.meeting_lat);
        const lng = Number($wire.meeting_lng);
        const hasPoint = $wire.meeting_lat !== null && $wire.meeting_lng !== null && !Number.isNaN(lat) && !Number.isNaN(lng);

        this.map = L.map(this.$refs.map).setView(hasPoint ? [lat, lng] : NAPOLI, hasPoint ? 15 : ZOOM_PROVINCIA);
        tiles().addTo(this.map);
        if (hasPoint) {
            this.marker = L.marker([lat, lng], { icon }).addTo(this.map);
        }
        this.map.on('click', (event) => this.place(event.latlng));
    },

    place(latlng) {
        if (this.marker) {
            this.marker.setLatLng(latlng);
        } else {
            this.marker = L.marker(latlng, { icon }).addTo(this.map);
        }
        $wire.set('meeting_lat', Number(latlng.lat.toFixed(6)), false);
        $wire.set('meeting_lng', Number(latlng.lng.toFixed(6)), false);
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

window.ridePreview = (lat, lng) => ({
    init() {
        const map = L.map(this.$el, { scrollWheelZoom: false }).setView([lat, lng], 15);
        tiles().addTo(map);
        L.marker([lat, lng], { icon, interactive: false }).addTo(map);
    },
});

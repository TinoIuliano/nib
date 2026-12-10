<div wire:ignore x-data="adminPointMap($wire)" class="admin-point-map">
    <style>
        .admin-point-map .ride-search { display: flex; gap: .5rem; }
        .admin-point-map .ride-search input { flex: 1; min-width: 0; padding: .5rem .75rem; border-radius: .5rem; border: 1px solid rgba(128, 128, 128, .4); background: transparent; color: inherit; }
        .admin-point-map .ride-search button { padding: .5rem 1rem; border-radius: .5rem; background: #d97706; color: #fff; font-weight: 600; }
        .admin-point-map .ride-results { margin-top: .5rem; border: 1px solid rgba(128, 128, 128, .4); border-radius: .5rem; overflow: hidden; }
        .admin-point-map .ride-results button { display: block; width: 100%; padding: .5rem .75rem; text-align: left; font-size: .875rem; }
        .admin-point-map .ride-results button:hover { background: rgba(128, 128, 128, .15); }
        .admin-point-map .ride-map { height: 22rem; width: 100%; border-radius: .5rem; z-index: 0; margin-top: .5rem; }
        .admin-point-map .ride-pin span { display: block; width: 28px; height: 28px; border-radius: 50% 50% 50% 0; background: #d97706; border: 3px solid #fff; box-shadow: 0 1px 4px rgba(0, 0, 0, .4); transform: rotate(-45deg); }
        @media (max-width: 639px) { .admin-point-map .ride-search { flex-direction: column; } }
    </style>
    <div class="ride-search">
        <input type="search" x-model="query" @keydown.enter.prevent="search()" placeholder="Cerca un indirizzo (es. Via Caracciolo, Napoli)" aria-label="Cerca un indirizzo">
        <button type="button" @click="search()" :disabled="searching">Cerca</button>
    </div>
    <p x-show="message" x-text="message" class="mt-2 text-sm" role="status"></p>
    <div x-show="results.length" class="ride-results" x-cloak>
        <template x-for="result in results" :key="result.place_id">
            <button type="button" @click="go(result)" x-text="result.display_name"></button>
        </template>
    </div>
    <div x-ref="map" class="ride-map" role="application" aria-label="Mappa per scegliere il punto di incontro"></div>
</div>

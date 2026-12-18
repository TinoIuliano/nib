<div>
    <section class="page-intro mb-8">
        <h1>{{ $ride ? __('Modifica il giro') : __('Crea un giro') }}</h1>
        <p>{{ $ride ? __('Aggiorna i dati del giro: i partecipanti restano iscritti.') : __('Compila i dati del giro e scegli il punto di incontro sulla mappa. Tutti i campi sono obbligatori, tranne la descrizione.') }}</p>
    </section>

    <div class="content-panel">
        <form wire:submit="save" class="space-y-4" novalidate>
            <fieldset>
                <legend class="mb-1 block text-sm font-medium">{{ __('Tipo di giro') }} *</legend>
                <div class="ride-type-switch">
                    <label><input type="radio" wire:model.live="type" value="reale" class="sr-only"><span>{{ __('Reale') }}</span></label>
                    <label><input type="radio" wire:model.live="type" value="virtuale" class="sr-only"><span class="is-virtual">{{ __('Virtuale') }}</span></label>
                </div>
                @error('type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </fieldset>

            <div>
                <label for="name" class="mb-1 block text-sm font-medium">{{ __('Nome del giro') }} *</label>
                <input id="name" type="text" wire:model="name" maxlength="255" class="w-full rounded border border-stone-300 px-3 py-2">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="starts_at" class="mb-1 block text-sm font-medium">{{ __('Data e ora di inizio') }} *</label>
                    <input id="starts_at" type="datetime-local" wire:model="starts_at" class="w-full rounded border border-stone-300 px-3 py-2">
                    @error('starts_at') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="ends_at" class="mb-1 block text-sm font-medium">{{ __('Data e ora di fine') }} *</label>
                    <input id="ends_at" type="datetime-local" wire:model="ends_at" class="w-full rounded border border-stone-300 px-3 py-2">
                    @error('ends_at') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="difficulty" class="mb-1 block text-sm font-medium">{{ __('Difficoltà') }} *</label>
                <select id="difficulty" wire:model="difficulty" class="w-full rounded border border-stone-300 px-3 py-2">
                    <option value="">{{ __('Seleziona…') }}</option>
                    @foreach ($difficulties as $level)
                        <option value="{{ $level->value }}">{{ __($level->label()) }}</option>
                    @endforeach
                </select>
                @error('difficulty') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="mb-1 block text-sm font-medium">{{ __('Descrizione (facoltativa)') }}</label>
                <textarea id="description" wire:model="description" rows="4" maxlength="2000" class="w-full rounded border border-stone-300 px-3 py-2"></textarea>
                @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            @if ($type === 'virtuale')
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="virtual_platform" class="mb-1 block text-sm font-medium">{{ __('Piattaforma') }} *</label>
                        <select id="virtual_platform" wire:model="virtual_platform" class="w-full rounded border border-stone-300 px-3 py-2">
                            <option value="">{{ __('Seleziona…') }}</option>
                            @foreach ($platforms as $platform)
                                <option value="{{ $platform->value }}">{{ $platform->label() }}</option>
                            @endforeach
                        </select>
                        @error('virtual_platform') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="virtual_link" class="mb-1 block text-sm font-medium">{{ __('Link all\'evento o al gruppo (facoltativo)') }}</label>
                        <input id="virtual_link" type="url" wire:model="virtual_link" maxlength="255" placeholder="https://" class="w-full rounded border border-stone-300 px-3 py-2">
                        @error('virtual_link') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            @endif

            @if ($type === 'reale')
            <div>
                <span class="mb-1 block text-sm font-medium">{{ __('Punto di incontro') }} *</span>
                <p class="mb-2 text-sm text-stone-600">{{ $meetingPoints->isNotEmpty() ? __('Scegli uno dei punti di incontro più usati oppure, se serve un altro luogo, cercalo e posizionalo sulla mappa.') : __('Puoi cercare un indirizzo per avvicinarti, poi tocca la mappa per posizionare il punto di incontro; puoi spostarlo toccando un altro punto.') }}</p>
                @if ($meetingPoints->isNotEmpty())
                    <label for="meeting_point_id" class="sr-only">{{ __('Punti di incontro predefiniti') }}</label>
                    <select id="meeting_point_id" wire:model.live="meeting_point_id" class="mb-3 w-full rounded border border-stone-300 px-3 py-2">
                        <option value="">{{ __('Altro punto: lo scelgo sulla mappa') }}</option>
                        @foreach ($meetingPoints as $point)
                            <option value="{{ $point->id }}">{{ $point->name }}{{ $point->description ? ' - '.$point->description : '' }}</option>
                        @endforeach
                    </select>
                @endif
                <div wire:ignore x-data="rideMap($wire)" @meeting-point-selected.window="goTo($event.detail)" @route-updated.window="drawRoute($event.detail.points)">
                    <div class="ride-search">
                        <input type="search" x-model="query" @keydown.enter.prevent="search()" placeholder="{{ __('Cerca un indirizzo (es. Via Caracciolo, Napoli)') }}" aria-label="{{ __('Cerca un indirizzo') }}" class="w-full rounded border border-stone-300 px-3 py-2">
                        <button type="button" @click="search()" :disabled="searching" class="button-primary"><x-icona nome="cerca" />{{ __('Cerca') }}</button>
                    </div>
                    <p x-show="message" x-text="message" class="mt-2 text-sm text-stone-600" role="status"></p>
                    <div x-show="results.length" class="ride-results" x-cloak>
                        <template x-for="result in results" :key="result.place_id">
                            <button type="button" @click="go(result)" x-text="result.display_name"></button>
                        </template>
                    </div>
                    <div x-ref="map" class="ride-map mt-2" role="application" aria-label="{{ __('Mappa per scegliere il punto di incontro') }}"></div>
                </div>
                @error('meeting_lat') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="gpx_track_id" class="mb-1 block font-semibold">{{ __('Traccia GPX (facoltativa)') }}</label>
                @if ($tracks->isEmpty())
                    <p class="text-sm">{{ __('Non hai ancora tracce.') }} <a href="{{ route('account.gpx-tracks') }}" class="underline">{{ __('Caricale nell\'Area Personale') }}</a>.</p>
                @else
                    <select id="gpx_track_id" wire:model.live="gpx_track_id" class="w-full rounded border border-stone-300 px-3 py-2">
                        <option value="">{{ __('Nessuna traccia') }}</option>
                        @foreach ($tracks as $track)
                            <option value="{{ $track->id }}">{{ $track->name }} ({{ $track->distanceKm() }} km)</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-sm text-stone-600">{{ __('Il percorso scelto viene disegnato nella mappa del punto di incontro, qui sopra, e sarà visibile a chi apre il giro.') }} <a href="{{ route('account.gpx-tracks') }}" class="underline">{{ __('Gestisci le tue tracce') }}</a></p>
                @endif
                @error('gpx_track_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            @endif

            <div class="flex flex-col gap-3 sm:flex-row">
                <button type="submit" class="button-primary button-success flex-1"><x-icona nome="registrati" />{{ $ride ? __('Salva le modifiche') : __('Crea il giro') }}</button>
                <a x-data href="{{ $ride ? route('rides.show', $ride) : route('account.home') }}" @click="if (document.referrer === $el.href) { $event.preventDefault(); history.back(); }" class="button-primary flex-1"><x-icona nome="annulla" />{{ __('Annulla') }}</a>
            </div>
        </form>
    </div>
</div>

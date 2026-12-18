<div>
    <section class="page-intro mb-8">
        <h1>{{ $ride ? __('Modifica il giro') : __('Crea un giro') }}</h1>
        <p>{{ $ride ? __('Aggiorna i dati del giro: i partecipanti restano iscritti.') : __('Compila i dati del giro e scegli il punto di incontro sulla mappa. Tutti i campi sono obbligatori, tranne la descrizione.') }}</p>
    </section>

    <div class="content-panel">
        <form wire:submit="save" class="space-y-4" novalidate>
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
                <div wire:ignore x-data="rideMap($wire)" @meeting-point-selected.window="goTo($event.detail)">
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

            <div class="flex flex-col gap-3 sm:flex-row">
                <button type="submit" class="button-primary button-success flex-1"><x-icona nome="registrati" />{{ $ride ? __('Salva le modifiche') : __('Crea il giro') }}</button>
                <a href="{{ $ride ? route('rides.show', $ride) : route('account.home') }}" class="button-primary flex-1"><x-icona nome="annulla" />{{ __('Annulla') }}</a>
            </div>
        </form>
    </div>
</div>

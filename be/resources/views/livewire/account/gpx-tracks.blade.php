<div>
    <section class="page-intro mb-8">
        <h1>{{ __('Le tue tracce GPX') }}</h1>
        <p>{{ __('Carica i percorsi che usi più spesso: quando crei un giro potrai sceglierne uno e vederlo sulla mappa. Le tracce sono private; il percorso scelto è visibile a chi apre il giro. Nelle tracce possono comparire luoghi sensibili (ad esempio casa tua): se serve, ritaglia il file prima di caricarlo.') }}</p>
    </section>

    <div class="content-panel">
        @if (session('status'))
            <p class="mb-4 rounded bg-green-100 px-3 py-2 text-sm text-green-900" role="status">{{ session('status') }}</p>
        @endif

        <h2 class="mb-3 text-lg font-bold">{{ __('Nuova traccia') }}</h2>
        @if ($tracks->count() >= $maxTracks)
            <p class="mb-4 text-sm">{{ __('Hai raggiunto il numero massimo di tracce: eliminane una per caricarne altre.') }}</p>
        @else
            <form wire:submit="save" class="mb-6 space-y-3" novalidate>
                <div>
                    <label for="gpx-name" class="mb-1 block text-sm font-medium">{{ __('Nome della traccia') }}</label>
                    <input id="gpx-name" type="text" wire:model="name" maxlength="100" class="w-full rounded border border-stone-300 px-3 py-2">
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="gpx-file" class="mb-1 block text-sm font-medium">{{ __('File GPX (massimo 2 MB)') }}</label>
                    <input id="gpx-file" type="file" wire:model="file" accept=".gpx" class="file-input">
                    <p wire:loading wire:target="file" class="mt-1 text-sm">{{ __('Caricamento in corso…') }}</p>
                    @error('file') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="button-primary button-success" wire:loading.attr="disabled" wire:target="file,save"><x-icona nome="salva" />{{ __('Carica traccia') }}</button>
            </form>
        @endif

        <h2 class="mb-3 text-lg font-bold">{{ __('Le mie tracce') }} ({{ $tracks->count() }})</h2>
        <ul class="csi-members">
            @forelse ($tracks as $track)
                <li wire:key="traccia-{{ $track->id }}" class="csi-member-row">
                    @if ($editingId === $track->id)
                        <form wire:submit="rename" class="w-full" novalidate>
                            <label for="rename-{{ $track->id }}" class="mb-1 block text-sm font-medium">{{ __('Nome della traccia') }}</label>
                            <input id="rename-{{ $track->id }}" type="text" wire:model="editingName" maxlength="100" class="w-full rounded border border-stone-300 px-3 py-2">
                            @error('editingName') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            <div class="mt-3 flex flex-wrap gap-2">
                                <button type="submit" class="button-primary button-success"><x-icona nome="salva" />{{ __('Salva') }}</button>
                                <button type="button" wire:click="cancelEdit" class="button-primary"><x-icona nome="annulla" />{{ __('Annulla') }}</button>
                            </div>
                        </form>
                    @else
                        <div class="csi-member-info">
                            <strong>{{ $track->name }}</strong>
                            <span class="text-sm">{{ $track->summary() }} · {{ trans_choice('{0} mai usata|{1} usata in 1 giro|[2,*] usata in :count giri', $track->rides_count) }}</span>
                        </div>
                        <div class="csi-member-actions">
                            <button type="button" wire:click="toggleMap({{ $track->id }})" class="button-primary" aria-expanded="{{ $mapFor === $track->id ? 'true' : 'false' }}"><x-icona nome="cerca" />{{ $mapFor === $track->id ? __('Nascondi mappa') : __('Mostra mappa') }}</button>
                            <a href="{{ route('gpx-tracks.download', $track) }}" class="button-primary"><x-icona nome="scarica" />{{ __('Scarica GPX') }}</a>
                            <button type="button" wire:click="edit({{ $track->id }})" class="button-primary"><x-icona nome="modifica" />{{ __('Rinomina') }}</button>
                            <button type="button" wire:click="delete({{ $track->id }})" wire:confirm="{{ __('Eliminare la traccia :nome?', ['nome' => $track->name]) }}" class="button-primary button-danger"><x-icona nome="cestino" />{{ __('Elimina') }}</button>
                        </div>
                        @if ($mapFor === $track->id && $mapRoute)
                            <div wire:ignore x-data="trackPreview(@js($mapRoute))" class="ride-map ride-map-preview w-full" role="img" aria-label="{{ __('Mappa del percorso :nome', ['nome' => $track->name]) }}"></div>
                        @endif
                    @endif
                </li>
            @empty
                <li class="csi-member-row">{{ __('Non hai ancora caricato tracce.') }}</li>
            @endforelse
        </ul>

        <div class="button-grid mt-6">
            <a href="{{ route('account.home') }}" data-indietro class="button-primary"><x-icona nome="indietro" />{{ __('Indietro') }}</a>
        </div>
    </div>
</div>

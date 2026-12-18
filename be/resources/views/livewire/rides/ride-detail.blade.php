@php
    $me = auth()->user();
    $joined = $ride->participants->contains('id', $me->id);
    $isOrganizer = $ride->user_id === $me->id;
@endphp
<div>
    <section class="page-intro mb-6{{ $ride->isVirtual() ? ' ride-virtual' : '' }}">
        @if ($ride->isVirtual())
            <span class="ride-virtual-tag">{{ __('Virtuale') }} · {{ $ride->platformLabel() }}</span>
        @endif
        <div class="flex flex-wrap items-start justify-between gap-2">
            <h1>{{ $ride->name }}</h1>
            <div class="flex items-center gap-2">
                <x-condividi :url="route('rides.show', $ride)" :title="__('Napoli in Bike: :nome del :data', ['nome' => $ride->name, 'data' => $ride->starts_at->translatedFormat('j F Y')])" />
                <span class="ride-badge ride-badge-{{ $ride->difficulty->value }}">{{ __($ride->difficulty->label()) }}</span>
            </div>
        </div>
        <p>
            <strong>{{ $ride->starts_at->translatedFormat('l j F Y, H:i') }}</strong>
            – {{ $ride->ends_at->isSameDay($ride->starts_at) ? $ride->ends_at->format('H:i') : $ride->ends_at->translatedFormat('j F Y, H:i') }}
        </p>
        <p class="ride-organizer-line"><x-icona nome="persona" />{{ __('Organizzato da') }} <strong class="ride-organizer">{{ $ride->organizer->publicName() }}</strong></p>
    </section>

    <div class="content-panel space-y-6">
        @if ($ride->description)
            <p class="whitespace-pre-line">{{ $ride->description }}</p>
        @endif

        @if ($ride->isVirtual())
            @if ($ride->virtual_link)
                <div>
                    <a href="{{ $ride->virtual_link }}" target="_blank" rel="noopener noreferrer" class="button-primary"><x-icona nome="avanti" />{{ __('Apri il link') }}</a>
                </div>
            @endif
        @else
        <div>
            <h2 class="mb-2 text-lg font-semibold">{{ $ride->gpxTrack ? __('Punto di incontro e percorso') : __('Punto di incontro') }}</h2>
            <div wire:ignore x-data="ridePreview({{ $ride->meeting_lat }}, {{ $ride->meeting_lng }}, @js($ride->gpxTrack?->route ?? []))" class="ride-map ride-map-preview" role="img" aria-label="{{ __('Anteprima della mappa con il punto di incontro') }}"></div>
            @if ($ride->gpxTrack)
                <p class="mt-2 text-sm">{{ __('Percorso') }}: {{ $ride->gpxTrack->name }} - {{ $ride->gpxTrack->summary() }}</p>
            @endif
            <p class="mt-2 text-sm"><a href="{{ $ride->mapUrl() }}" target="_blank" rel="noopener noreferrer" class="underline">{{ __('Apri la mappa') }}</a></p>
            @if ($ride->gpxTrack)
                <a href="{{ route('rides.gpx', $ride) }}" class="button-primary mt-2"><x-icona nome="scarica" />{{ __('Scarica GPX') }}</a>
            @endif
        </div>
        @endif

        <hr class="ride-divider">

        <div>
            <h2 class="text-lg font-semibold">{{ __('Partecipanti') }} ({{ $ride->participants->count() }}) · {{ __('Commenti') }} ({{ $ride->comments()->count() }}) · {{ __('Foto') }} ({{ $ride->photos()->count() }})</h2>
            @if ($ride->participants->isEmpty())
                <p class="text-sm text-stone-600">{{ __('Nessun partecipante per ora.') }}</p>
            @else
                <ul class="mt-1 flex flex-wrap gap-2 text-sm">
                    @foreach ($ride->participants as $participant)
                        <li class="ride-chip">
                            {{ $participant->publicName() }}
                            @if ($canEdit)
                                <button type="button" wire:click="removeParticipant({{ $participant->id }})" wire:confirm="{{ __('Togliere :nome dai partecipanti?', ['nome' => $participant->publicName()]) }}" class="ml-1 font-bold" aria-label="{{ __('Togli :nome dai partecipanti', ['nome' => $participant->publicName()]) }}">&times;</button>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif

            @if ($canEdit && $addableUsers->isNotEmpty())
                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <label for="new_participant_id" class="sr-only">{{ __('Aggiungi un partecipante') }}</label>
                    <select id="new_participant_id" wire:model="newParticipantId" class="rounded border border-stone-300 px-3 py-2 text-sm">
                        <option value="">{{ __('Aggiungi un partecipante…') }}</option>
                        @foreach ($addableUsers as $candidate)
                            <option value="{{ $candidate->id }}">{{ $candidate->publicName() }}</option>
                        @endforeach
                    </select>
                    <button type="button" wire:click="addParticipant" class="button-primary button-success"><x-icona nome="piu" />{{ __('Aggiungi') }}</button>
                </div>
            @endif
        </div>

        <div>
            @if ($ride->isFinished())
                <p class="text-sm ride-finished">{{ __('Giro concluso.') }}</p>
            @elseif ($isOrganizer)
                <p class="text-sm ride-organizer-note">{{ __('Sei l\'organizzatore di questo giro.') }}</p>
            @else
                <button type="button" wire:click="toggleParticipation" wire:loading.attr="disabled" class="button-primary {{ $joined ? '' : 'button-success' }}">
                    <x-icona nome="{{ $joined ? 'ritira' : 'salva' }}" />{{ $joined ? __('Togli la partecipazione') : __('Partecipa') }}
                </button>
            @endif
        </div>

        @if ($canDelete && $confirmingDelete)
            <hr class="ride-divider">

            <div class="space-y-3" role="alertdialog" aria-labelledby="titolo-elimina">
                    <h2 id="titolo-elimina" class="text-lg font-semibold">{{ __('Elimina il giro') }}</h2>
                    <div>
                        <label for="new_organizer_id" class="mb-1 block text-sm font-medium">{{ __('Passa l\'organizzazione a (facoltativo)') }}</label>
                        <select id="new_organizer_id" wire:model.live="newOrganizerId" class="w-full rounded border border-stone-300 px-3 py-2">
                            <option value="">{{ __('Nessuno: elimina definitivamente il giro') }}</option>
                            @if ($participantCandidates->isNotEmpty())
                                <optgroup label="{{ __('Partecipanti') }}">
                                    @foreach ($participantCandidates as $candidate)
                                        <option value="{{ $candidate->id }}">{{ $candidate->publicName() }}</option>
                                    @endforeach
                                </optgroup>
                            @endif
                            @if ($otherCandidates->isNotEmpty())
                                <optgroup label="{{ __('Altri utenti') }}">
                                    @foreach ($otherCandidates as $candidate)
                                        <option value="{{ $candidate->id }}">{{ $candidate->publicName() }}</option>
                                    @endforeach
                                </optgroup>
                            @endif
                        </select>
                        @error('newOrganizerId') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <p class="text-sm text-stone-600">
                        {{ $newOrganizerId ? __('Il giro resterà attivo con il nuovo organizzatore.') : __('Senza un nuovo organizzatore il giro verrà eliminato per sempre, insieme all\'elenco dei partecipanti.') }}
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" wire:click="deleteRide" wire:loading.attr="disabled" class="button-primary button-danger">
                            <x-icona nome="cestino" />{{ $newOrganizerId ? __('Passa l\'organizzazione ed esci') : __('Elimina definitivamente') }}
                        </button>
                        <button type="button" wire:click="$set('confirmingDelete', false)" class="button-primary"><x-icona nome="annulla" />{{ __('Annulla') }}</button>
                    </div>
                </div>
        @endif

        <hr class="ride-divider">


        <hr class="ride-divider">

        <livewire:rides.ride-photos :ride="$ride" :key="'foto-'.$ride->id" />

        <hr class="ride-divider">

        <livewire:rides.ride-comments :ride="$ride" :key="'commenti-'.$ride->id" />

        <div class="flex flex-wrap gap-3">
            @if (! $confirmingDelete || ! $canDelete)
                @if ($canEdit)
                    <a href="{{ route('rides.edit', $ride) }}" class="button-primary"><x-icona nome="modifica" />{{ __('Modifica giro') }}</a>
                @endif
                @if ($canDelete)
                    <button type="button" wire:click="$set('confirmingDelete', true)" class="button-primary button-danger"><x-icona nome="cestino" />{{ __('Elimina giro') }}</button>
                @endif
            @endif
            <a href="{{ route('home') }}" data-indietro class="button-primary"><x-icona nome="indietro" />{{ __('Indietro') }}</a>
        </div>
    </div>
</div>

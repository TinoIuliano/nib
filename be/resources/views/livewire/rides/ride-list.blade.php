<section data-tour="giri" class="{{ $history ? '' : 'mt-7 sm:mt-11' }}" aria-labelledby="titolo-giri">
    <h2 id="titolo-giri" class="mb-4 text-2xl font-semibold">{{ $history ? __('Storico giri') : __('Giri in programma') }}</h2>

    @if (session('status'))
        <p class="mb-4 rounded bg-amber-100 px-3 py-2 text-sm text-amber-900" role="status">{{ session('status') }}</p>
    @endif

    @php $me = auth()->user(); @endphp
    <div class="space-y-4">
        @forelse ($rides as $ride)
            @php
                $joined = $ride->participants->contains('id', $me->id);
                $isOrganizer = $ride->user_id === $me->id;
            @endphp
            <article class="content-panel{{ $ride->isVirtual() ? ' ride-virtual' : '' }}" wire:key="ride-{{ $ride->id }}">
                @if ($ride->isVirtual())
                    <span class="ride-virtual-tag">{{ __('Virtuale') }} · {{ $ride->platformLabel() }}</span>
                @endif
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <h3 class="ride-title"><a href="{{ route('rides.show', $ride) }}" class="hover:underline">{{ $ride->name }}</a></h3>
                    <div class="flex items-center gap-2">
                        <x-condividi :url="route('rides.show', $ride)" :title="__('Napoli in Bike: :nome del :data', ['nome' => $ride->name, 'data' => $ride->starts_at->translatedFormat('j F Y')])" />
                        <span class="ride-badge ride-badge-{{ $ride->difficulty->value }}">{{ __($ride->difficulty->label()) }}</span>
                    </div>
                </div>

                <p class="mt-2 text-sm">
                    <strong>{{ $ride->starts_at->translatedFormat('l j F Y, H:i') }}</strong>
                    – {{ $ride->ends_at->isSameDay($ride->starts_at) ? $ride->ends_at->format('H:i') : $ride->ends_at->translatedFormat('j F Y, H:i') }}
                </p>
                <p class="ride-organizer-line text-sm"><x-icona nome="persona" />{{ __('Organizzato da') }} <strong class="ride-organizer">{{ $ride->organizer->publicName() }}</strong></p>

                @if ($ride->description)
                    <p class="mt-3 whitespace-pre-line">{{ $ride->description }}</p>
                @endif

                @if ($ride->isVirtual())
                    @if ($ride->virtual_link)
                        <a href="{{ $ride->virtual_link }}" target="_blank" rel="noopener noreferrer" class="button-primary mt-3"><x-icona nome="avanti" />{{ __('Apri il link') }}</a>
                    @endif
                @else
                <div wire:ignore x-data="ridePreview({{ $ride->meeting_lat }}, {{ $ride->meeting_lng }}, @js($ride->gpxTrack?->route ?? []))" class="ride-map ride-map-preview mt-3" role="img" aria-label="{{ __('Mappa con il punto di incontro') }}{{ $ride->gpxTrack ? ' '.__('e il percorso') : '' }}"></div>
                @if ($ride->gpxTrack)
                    <p class="mt-2 text-sm">{{ __('Percorso') }}: {{ $ride->gpxTrack->name }} - {{ $ride->gpxTrack->summary() }}</p>
                @endif
                @endif

                <hr class="ride-divider">

                <div>
                    <h4 class="text-sm font-semibold">{{ __('Partecipanti') }} ({{ $ride->participants->count() }}) · {{ __('Commenti') }} ({{ $ride->comments_count }}) · {{ __('Foto') }} ({{ $ride->photos_count }})</h4>
                    @if ($ride->participants->isEmpty())
                        <p class="text-sm text-stone-600">{{ __('Nessun partecipante per ora.') }}</p>
                    @else
                        <ul class="mt-1 flex flex-wrap gap-2 text-sm">
                            @foreach ($ride->participants as $participant)
                                <li class="ride-chip">{{ $participant->publicName() }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                @if ($ride->photos_count > 0)
                    <livewire:rides.ride-photos :ride="$ride" :readonly="true" :key="'foto-lista-'.$ride->id.'-'.$ride->photos_count" />
                @endif

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    @if ($ride->isFinished())
                        <p class="text-sm ride-finished">{{ __('Giro concluso.') }}</p>
                    @elseif ($isOrganizer)
                        <p class="text-sm ride-organizer-note">{{ __('Sei l\'organizzatore di questo giro.') }}</p>
                    @else
                        <button type="button" wire:click="toggleParticipation({{ $ride->id }})" wire:loading.attr="disabled" class="button-primary {{ $joined ? '' : 'button-success' }}">
                            <x-icona nome="{{ $joined ? 'ritira' : 'salva' }}" />{{ $joined ? __('Togli la partecipazione') : __('Partecipa') }}
                        </button>
                    @endif
                    <a href="{{ route('rides.show', $ride) }}" class="button-primary"><x-icona nome="avanti" />{{ __('Dettagli Giro') }}</a>
                </div>
            </article>
        @empty
            <p class="content-panel">{{ $history ? __('Non ci sono ancora giri conclusi.') : __('Non ci sono ancora giri in programma.') }}</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $rides->links() }}</div>
</section>

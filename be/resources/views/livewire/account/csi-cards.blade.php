<div>
    <section class="page-intro mb-8">
        <h1>{{ __('Tessere CSI') }}</h1>
        <p>{{ __('Carica la tessera CSI di ogni socio: l\'immagine deve contenere una sola tessera, ritagliata. Il socio la vedrà nella sua area personale, in «Tessera Socio». Le immagini sono private: le vedono solo il socio e chi gestisce le tessere.') }}</p>
    </section>

    <div class="content-panel">
        @if (session('status'))
            <p class="mb-4 rounded bg-green-100 px-3 py-2 text-sm text-green-900" role="status">{{ session('status') }}</p>
        @endif

        <nav class="csi-years" aria-label="{{ __('Anno di tesseramento') }}">
            @foreach ($years as $anno)
                <button type="button" wire:click="selectYear({{ $anno }})" wire:key="anno-{{ $anno }}" class="button-primary {{ $anno === $year ? 'is-active' : '' }}" @if ($anno === $year) aria-current="true" @endif><x-icona nome="calendario" />{{ $anno }}</button>
            @endforeach
        </nav>

        <div class="mb-4">
            <label for="ricerca-soci" class="mb-1 block text-sm font-medium">{{ __('Cerca un socio') }}</label>
            <input id="ricerca-soci" type="search" wire:model.live.debounce.300ms="search" maxlength="100" class="w-full rounded border border-stone-300 px-3 py-2">
        </div>

        <h2 class="mb-3 text-lg font-bold">{{ __('Soci - tesseramento :anno', ['anno' => $year]) }}</h2>

        <ul class="csi-members">
            @forelse ($members as $member)
                @php($hasCard = $member->csiCards->isNotEmpty())
                <li wire:key="socio-{{ $member->id }}" class="csi-member-row">
                    <div class="csi-member-info">
                        <strong>{{ $member->name }}</strong>
                        <span class="csi-member-status {{ $hasCard ? 'is-ok' : '' }}">{{ $hasCard ? __('Tessera caricata') : __('Tessera mancante') }}</span>
                    </div>
                    <div class="csi-member-actions">
                        <button type="button" wire:click="startUpload({{ $member->id }})" class="button-primary"><x-icona nome="immagine" />{{ $hasCard ? __('Sostituisci tessera CSI') : __('Carica tessera CSI') }}</button>
                        @if ($hasCard)
                            <button type="button" wire:click="remove({{ $member->id }})" wire:confirm="{{ __('Rimuovere la tessera CSI di :nome?', ['nome' => $member->name]) }}" class="button-primary button-danger"><x-icona nome="cestino" />{{ __('Rimuovi') }}</button>
                        @endif
                    </div>

                    @if ($uploadingFor === $member->id)
                        <form wire:submit="save" class="csi-upload" novalidate>
                            <label for="tessera-{{ $member->id }}" class="mb-1 block text-sm font-medium">{{ __('Immagine della tessera di :nome', ['nome' => $member->name]) }}</label>
                            <input id="tessera-{{ $member->id }}" type="file" wire:model="card" accept="image/jpeg,image/png,image/webp" class="file-input">
                            <p class="mt-1 text-sm">{{ __('Premi «Scegli file» per selezionare l\'immagine (JPG, PNG o WebP), poi premi «Salva».') }}</p>
                            <p wire:loading wire:target="card" class="mt-1 text-sm">{{ __('Caricamento in corso…') }}</p>
                            @error('card') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            <div class="mt-3 flex flex-wrap gap-2">
                                <button type="submit" class="button-primary button-success" wire:loading.attr="disabled" wire:target="card,save"><x-icona nome="salva" />{{ __('Salva') }}</button>
                                <button type="button" wire:click="cancelUpload" class="button-primary"><x-icona nome="annulla" />{{ __('Annulla') }}</button>
                            </div>
                        </form>
                    @endif
                </li>
            @empty
                <li class="csi-member-row">{{ __('Nessun socio trovato.') }}</li>
            @endforelse
        </ul>

        <div class="mt-4">{{ $members->links() }}</div>

        <div class="button-grid mt-6">
            <a href="{{ route('account.home') }}" data-indietro class="button-primary"><x-icona nome="indietro" />{{ __('Indietro') }}</a>
        </div>
    </div>
</div>

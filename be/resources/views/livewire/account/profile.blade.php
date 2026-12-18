<div>
    <section class="page-intro mb-8">
        <h1>{{ __('Modifica profilo') }}</h1>
        <p>{{ __('Completa il tuo profilo: tutti i campi sono facoltativi. Email e password si cambiano dall\'accesso.') }}</p>
    </section>

    <div class="content-panel">
        @if (session('status'))
            <p class="mb-4 rounded bg-green-100 px-3 py-2 text-sm text-green-900" role="status">{{ session('status') }}</p>
        @endif

        <form wire:submit="save" class="space-y-4" novalidate>
            <div class="profile-avatar-row">
                @if ($avatar && $avatar->isPreviewable())
                    <img src="{{ $avatar->temporaryUrl() }}" alt="{{ __('Anteprima della nuova foto profilo') }}" class="profile-avatar" width="96" height="96">
                @elseif ($user->avatarUrl())
                    <button type="button" class="avatar-open" data-foto-intera="{{ $user->avatarUrl() }}" data-foto-alt="{{ __('La tua foto profilo') }}" aria-label="{{ __('Ingrandisci la tua foto profilo') }}">
                        <img src="{{ $user->avatarUrl(240) }}" alt="" class="profile-avatar" width="96" height="96">
                    </button>
                @else
                    <span class="profile-avatar profile-avatar-empty" aria-hidden="true"><x-icona nome="persona" /></span>
                @endif
                <div class="space-y-2">
                    <input type="file" id="avatar" x-ref="file" wire:model="avatar" accept="image/jpeg,image/png,image/webp" class="sr-only" tabindex="-1" aria-hidden="true">
                    <button type="button" x-data x-on:click="document.getElementById('avatar').click()" class="button-primary"><x-icona nome="immagine" />{{ $user->avatar_path ? __('Cambia foto') : __('Aggiungi foto profilo') }}</button>
                    @if ($user->avatar_path)
                        <button type="button" wire:click="removeAvatar" wire:confirm="{{ __('Rimuovere la foto profilo?') }}" class="button-primary button-danger"><x-icona nome="cestino" />{{ __('Rimuovi foto') }}</button>
                    @endif
                    <p wire:loading wire:target="avatar" class="text-sm">{{ __('Caricamento in corso…') }}</p>
                    @if ($avatar)
                        <p class="text-sm">{{ __('Foto pronta: premi «Salva profilo» per applicarla.') }}</p>
                    @endif
                    @error('avatar') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="first_name" class="mb-1 block text-sm font-medium">{{ __('Nome') }}</label>
                    <input id="first_name" type="text" wire:model="first_name" maxlength="100" autocomplete="given-name" class="w-full rounded border border-stone-300 px-3 py-2">
                    @error('first_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="last_name" class="mb-1 block text-sm font-medium">{{ __('Cognome') }}</label>
                    <input id="last_name" type="text" wire:model="last_name" maxlength="100" autocomplete="family-name" class="w-full rounded border border-stone-300 px-3 py-2">
                    @error('last_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="nickname" class="mb-1 block text-sm font-medium">{{ __('Nickname') }}</label>
                    <input id="nickname" type="text" wire:model="nickname" maxlength="50" autocomplete="nickname" class="w-full rounded border border-stone-300 px-3 py-2" aria-describedby="nickname-aiuto">
                    <p id="nickname-aiuto" class="mt-1 text-sm">{{ __('Se lo inserisci, al posto del tuo nome verrà mostrato questo nickname (giri, foto, commenti, squadra). Deve essere unico.') }}</p>
                    @error('nickname') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <span class="mb-1 block text-sm font-medium">{{ __('Data di nascita') }}</span>
                    @php
                        $mesi = ['gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno', 'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'];
                        $selectClass = 'min-w-0 flex-1 rounded border border-stone-300 px-3 py-2';
                    @endphp
                    <div class="flex gap-2">
                        <select wire:model="birth_day" aria-label="{{ __('Giorno') }}" autocomplete="bday-day" class="{{ $selectClass }}">
                            <option value="">{{ __('Giorno') }}</option>
                            @foreach (range(1, 31) as $giorno)
                                <option value="{{ $giorno }}">{{ $giorno }}</option>
                            @endforeach
                        </select>
                        <select wire:model="birth_month" aria-label="{{ __('Mese') }}" autocomplete="bday-month" class="{{ $selectClass }}">
                            <option value="">{{ __('Mese') }}</option>
                            @foreach ($mesi as $indice => $mese)
                                <option value="{{ $indice + 1 }}">{{ ucfirst($mese) }}</option>
                            @endforeach
                        </select>
                        <select wire:model="birth_year" aria-label="{{ __('Anno') }}" autocomplete="bday-year" class="{{ $selectClass }}">
                            <option value="">{{ __('Anno') }}</option>
                            @foreach ($birthYears as $anno)
                                <option value="{{ $anno }}">{{ $anno }}</option>
                            @endforeach
                        </select>
                    </div>
                    <p class="mt-1 text-xs text-stone-500">{{ __('Facoltativa. Agli altri soci viene mostrata solo l\'età, mai la data di nascita.') }}</p>
                    @error('birth_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="weight" class="mb-1 block text-sm font-medium">{{ __('Peso (kg)') }}</label>
                    <input id="weight" type="text" inputmode="decimal" wire:model="weight" class="w-full rounded border border-stone-300 px-3 py-2">
                    @error('weight') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="strava_url" class="mb-1 block text-sm font-medium">{{ __('Profilo Strava') }}</label>
                <input id="strava_url" type="url" wire:model="strava_url" maxlength="255" placeholder="https://www.strava.com/athletes/…" class="w-full rounded border border-stone-300 px-3 py-2">
                @error('strava_url') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="phone" class="mb-1 block text-sm font-medium">{{ __('Telefono') }}</label>
                <input id="phone" type="tel" wire:model="phone" maxlength="30" autocomplete="tel" class="w-full rounded border border-stone-300 px-3 py-2">
                @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="flex items-start gap-2 text-sm">
                    <input type="checkbox" wire:model="accept_marketing" class="mt-1">
                    <span>{{ __('Desidero ricevere via email novità e comunicazioni promozionali da :app. Posso revocare il consenso in ogni momento (anche dal link in fondo a ogni email). Le email di servizio ti arrivano comunque.', ['app' => config('app.name')]) }}</span>
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" wire:loading.attr="disabled" wire:target="save,avatar" class="button-primary button-success"><x-icona nome="salva" />{{ __('Salva profilo') }}</button>
                <a href="{{ route('account.home') }}" class="button-primary"><x-icona nome="indietro" />{{ __('Torna all\'area personale') }}</a>
            </div>
        </form>
    </div>
</div>
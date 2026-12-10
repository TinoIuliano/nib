<div>
    <section class="page-intro mb-8">
        <h1>{{ __('Contattaci') }}</h1>
        <p>{{ __('Hai domande, dubbi o proposte? Scrivici usando il modulo qui sotto: ti risponderemo il prima possibile.') }}</p>
    </section>

    <div class="form-panel">
        @if ($sent)
            <p class="rounded bg-green-100 px-3 py-2 text-sm text-green-900">{{ __('Grazie! Il tuo messaggio è stato inviato: ti risponderemo il prima possibile.') }}</p>
        @else
            <form wire:submit="send" class="space-y-4">
                <div>
                    <label for="name" class="mb-1 block text-sm font-medium">{{ __('Nome') }}</label>
                    <input id="name" type="text" wire:model="name" maxlength="100" autocomplete="name" required class="w-full rounded border border-stone-300 px-3 py-2">
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email" class="mb-1 block text-sm font-medium">{{ __('Email') }}</label>
                    <input id="email" type="email" wire:model="email" autocomplete="email" required class="w-full rounded border border-stone-300 px-3 py-2">
                    @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="subject" class="mb-1 block text-sm font-medium">{{ __('Oggetto') }}</label>
                    <select id="subject" wire:model="subject" required class="w-full rounded border border-stone-300 px-3 py-2">
                        @foreach (\App\Models\ContactMessage::SUBJECTS as $key => $label)
                            <option value="{{ $key }}">{{ __($label) }}</option>
                        @endforeach
                    </select>
                    @error('subject') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="message" class="mb-1 block text-sm font-medium">{{ __('Messaggio') }}</label>
                    <textarea id="message" wire:model="message" rows="6" maxlength="5000" required class="w-full rounded border border-stone-300 px-3 py-2"></textarea>
                    @error('message') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="hidden" aria-hidden="true">
                    <label for="website">{{ __('Non compilare') }}</label>
                    <input id="website" type="text" wire:model="website" tabindex="-1" autocomplete="off">
                </div>
                <div>
                    <label class="flex items-start gap-2 text-sm">
                        <input type="checkbox" wire:model="accept_privacy" class="mt-1" required>
                        <span>{!! __('Ho letto l\':privacy e acconsento all\'uso dei miei dati solo per ricevere una risposta.', [
                            'privacy' => '<a href="'.route('pages.show', 'privacy').'" target="_blank" rel="noopener" class="underline">'.e(__('informativa sulla privacy')).'</a>',
                        ]) !!}</span>
                    </label>
                    @error('accept_privacy') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="button-primary w-full"><x-icona nome="invia" />{{ __('Invia') }}</button>
            </form>
        @endif
    </div>
</div>

<div>
<div wire:key="galleria-{{ md5($photos->pluck('id')->implode(',')) }}" x-data="{ open: null, photos: @js($gallery), go(n) { this.open = (n + this.photos.length) % this.photos.length } }"
     @keydown.escape.window="open = null"
     @keydown.arrow-right.window="open !== null && go(open + 1)"
     @keydown.arrow-left.window="open !== null && go(open - 1)">
    @unless ($readonly)
        <h2 class="text-lg font-semibold">{{ __('Foto') }} ({{ $photos->count() }})</h2>
    @endunless

    @if ($photos->isEmpty())
        <p @class(['text-sm text-stone-600', 'sr-only' => $readonly])>{{ __('Ancora nessuna foto.') }}</p>
        <p hidden class="text-sm text-stone-600">{{ __('Ancora nessuna foto.') }}</p>
    @else
        <ul class="ride-gallery {{ $readonly ? 'ride-gallery-compact' : '' }}">
            @foreach ($photos as $i => $photo)
                <li wire:key="foto-{{ $photo->id }}" class="ride-gallery-item">
                    <button type="button" @click="open = {{ $i }}" class="ride-gallery-open" aria-label="{{ __('Ingrandisci la foto :n', ['n' => $i + 1]) }}">
                        <img src="{{ $photo->thumbUrl() }}" srcset="{{ $photo->srcset() }}" sizes="(min-width: 40rem) 8rem, 33vw" width="480" height="480" decoding="async" alt="{{ __('Foto del giro di :nome', ['nome' => $photo->author->publicName()]) }}" loading="lazy">
                    </button>
                    @if (! $readonly && auth()->user()->canManagePhoto($photo))
                        <button type="button" wire:click="delete({{ $photo->id }})" wire:confirm="{{ __('Eliminare questa foto?') }}" class="ride-gallery-delete" aria-label="{{ __('Elimina la foto :n', ['n' => $i + 1]) }}">&times;</button>
                    @endif
                </li>
            @endforeach
        </ul>

        <div x-show="open !== null" x-cloak x-transition.opacity class="ride-lightbox" role="dialog" aria-modal="true" aria-label="{{ __('Galleria foto') }}" @click.self="open = null">
            <button type="button" class="ride-lightbox-btn ride-lightbox-close" @click="open = null" aria-label="{{ __('Chiudi') }}">&times;</button>
            <button type="button" class="ride-lightbox-btn ride-lightbox-prev" x-show="photos.length > 1" @click="go(open - 1)" aria-label="{{ __('Foto precedente') }}">&lsaquo;</button>
            <figure class="ride-lightbox-figure">
                <img :src="open !== null ? photos[open].url : ''" :alt="open !== null ? '{{ __('Foto di') }} ' + photos[open].author : ''">
                <figcaption x-text="open !== null ? (open + 1) + ' / ' + photos.length + ' · ' + photos[open].author : ''"></figcaption>
            </figure>
            <button type="button" class="ride-lightbox-btn ride-lightbox-next" x-show="photos.length > 1" @click="go(open + 1)" aria-label="{{ __('Foto successiva') }}">&rsaquo;</button>
        </div>
    @endif
</div>

    @if ($canAdd)
        <div class="mt-4 space-y-2" x-data>
            <input type="file" id="ride-photos-input" x-ref="file" wire:model="uploads" x-on:livewire-upload-finish="$wire.save()" multiple accept="image/jpeg,image/png,image/webp" class="sr-only" tabindex="-1" aria-hidden="true">
            <button type="button" x-on:click="$refs.file.click()" wire:loading.attr="disabled" wire:target="uploads,save" class="button-primary button-success"><x-icona nome="immagine" />{{ __('Carica foto') }}</button>
            <p wire:loading wire:target="uploads,save" class="text-sm">{{ __('Caricamento in corso…') }}</p>
            @error('uploads') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            @error('uploads.*') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            <p class="text-xs text-stone-600">{{ __('JPG, PNG o WebP, fino a 10 MB ciascuna (vengono ridimensionate e convertite in WebP).') }}</p>
        </div>
    @endif
</div>

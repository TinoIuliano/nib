@props(['gtmId'])
<div data-cookie-banner data-gtm-id="{{ $gtmId }}" hidden role="dialog" aria-labelledby="cookie-banner-title" aria-describedby="cookie-banner-text"
    class="fixed inset-x-0 bottom-0 z-50 border-t border-stone-300 bg-surface p-4 shadow-lg sm:p-5">
    <div class="mx-auto flex max-w-6xl flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="text-sm">
            <h2 id="cookie-banner-title" class="mb-1 font-semibold">{{ __('Cookie di misurazione') }}</h2>
            <p id="cookie-banner-text">{{ __('Con il tuo consenso usiamo Google Tag Manager per capire come viene usato il sito. Se rifiuti, non viene caricato nessuno strumento di terze parti. Puoi cambiare idea in ogni momento dal link «Gestisci cookie» in fondo alla pagina.') }}
                <a href="{{ route('pages.show', 'cookie-policy') }}" class="underline">{{ __('Cookie policy') }}</a></p>
        </div>
        <div class="flex shrink-0 gap-3">
            <button type="button" class="button-primary" data-cookie-choice="denied"><x-icona nome="annulla" />{{ __('Rifiuta') }}</button>
            <button type="button" class="button-primary" data-cookie-choice="granted"><x-icona nome="salva" />{{ __('Accetta') }}</button>
        </div>
    </div>
</div>

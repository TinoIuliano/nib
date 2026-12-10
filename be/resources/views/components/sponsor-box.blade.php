@php($sponsors = \App\Models\Sponsor::visible()->get())
@if ($sponsors->isNotEmpty())
    <section class="sponsor-box mt-7 sm:mt-11" aria-labelledby="titolo-sponsor">
        <h2 id="titolo-sponsor" class="mb-4 text-2xl font-semibold">{{ __('I nostri sponsor') }}</h2>
        <div class="content-panel sponsor-panel">
            <x-sponsor-logos :sponsors="$sponsors" />
            <a href="{{ route('sponsors.index') }}" class="sponsor-more">{{ __('Scopri tutti gli sponsor') }}</a>
            <a href="{{ route('contact.show', ['oggetto' => 'sponsor']) }}" class="sponsor-more">{{ __('Vuoi diventare sponsor? Contattaci') }}</a>
        </div>
    </section>
@endif

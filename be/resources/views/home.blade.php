<x-layouts.app>
    <section class="home-hero">
        <div data-tour="home-box" class="form-panel home-access @auth home-access-grid @endauth">
            @auth
                <p class="home-access-legend">{{ __('Ciao') }}, <strong class="font-semibold">{{ auth()->user()->name }}</strong>!</p>
            @endauth
            <div class="home-access-buttons">
                @auth
                    <a href="{{ route('rides.create') }}" class="button-primary button-success w-full" data-tour="btn-crea-giro"><x-icona nome="registrati" />{{ __('Crea Giro') }}</a>
                    <a href="#titolo-giri" data-tour="btn-vedi-giri" class="button-primary w-full"><x-icona nome="avanti" />{{ __('Prossimi Giri') }}</a>
                    <a href="{{ route('rides.history') }}" data-tour="btn-storico" class="button-primary w-full"><x-icona nome="calendario" />{{ __('Storico Giri') }}</a>
                    <a href="{{ route('account.home') }}" data-tour="btn-area-personale" class="button-primary w-full"><x-icona nome="persona" />{{ __('Area Personale') }}</a>
                    @if (auth()->user()->canManageCsiCards())
                        <a href="{{ route('account.csi-cards') }}" data-tour="btn-tessere-csi" class="button-primary w-full"><x-icona nome="persone" />{{ __('Tessere CSI') }}</a>
                    @endif
                    @if (auth()->user()->isAdmin())
                        <a href="{{ url('/admin') }}" class="button-primary w-full"><x-icona nome="impostazioni" />{{ __('Pannello Admin') }}</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="button-primary w-full"><x-icona nome="accedi" />{{ __('Accedi') }}</a>
                    <a href="{{ route('register') }}" class="button-primary button-success w-full"><x-icona nome="registrati" />{{ __('Registrati') }}</a>
                @endauth
            </div>
            <div class="home-access-social">
                <span class="home-access-social-label">{{ __('Seguici') }}</span>
                <x-social-links :chip="true" />
            </div>
        </div>
    </section>

    @auth
        <livewire:rides.ride-list />
    @endauth

    <x-pagine-box />
    <x-news-ciclismo />
    <x-sponsor-box />
</x-layouts.app>

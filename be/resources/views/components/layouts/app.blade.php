<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="{{ asset('theme.js') }}?v={{ filemtime(public_path('theme.js')) }}"></script>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <title>{{ $fullTitle ?? ((isset($title) ? \Illuminate\Support\Str::limit($title, max(70 - mb_strlen(config('app.name')) - 3, 10), '…').' - ' : '').config('app.name')) }}</title>
    <meta name="description" content="{{ $description ?? __(':app: il sito per chi ama pedalare a Napoli.', ['app' => config('app.name')]) }}">
    @php
        $canonicalUrl = url()->current();
        $mainMenu = array_merge(config('menu.main'), \App\Models\Page::menuItems());
        $legalMenu = array_merge(config('menu.legal'), \App\Models\Page::legalItems());
        $gtmId = \App\Models\SiteSetting::gtmAttivo();
        $isActive = fn (array $item) => isset($item['params'])
            ? request()->url() === route($item['route'], $item['params'])
            : request()->routeIs($item['active'] ?? $item['route']);
        $menuUrl = fn (array $item) => route($item['route'], $item['params'] ?? []);
        $noindexPage = ($noindex ?? false) || request()->is('area-personale*');
    @endphp
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="it_IT">
    <meta property="og:title" content="{{ isset($title) ? $title : config('app.name') }}">
    <meta property="og:description" content="{{ $description ?? __(':app: il sito per chi ama pedalare a Napoli.', ['app' => config('app.name')]) }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $ogImage ?? asset('images/og-default.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ isset($ogImage) ? __('Mappa del punto di incontro del giro') : config('app.name') }}">
    <meta name="twitter:card" content="summary_large_image">
    @if ($noindexPage)
        <meta name="robots" content="noindex, follow">
    @endif
    {{ $head ?? '' }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col text-stone-800 antialiased">
    <a href="#contenuto" class="sr-only z-50 rounded bg-surface p-4 focus:not-sr-only focus:fixed focus:left-4 focus:top-4">{{ __('Vai al contenuto') }}</a>
    <header class="site-header" data-site-header>
        <div class="header-inner">
            <a href="{{ route('home') }}" class="site-brand" aria-label="{{ config('app.name') }} - Home">
                <span class="brand-copy">
                    <strong>Napoli <em>in Bike</em></strong>
                </span>
            </a>
            <div class="header-actions">
                <button type="button" class="header-control theme-control" data-theme-toggle data-label-to-light="{{ __('Passa al tema chiaro') }}" data-label-to-dark="{{ __('Passa al tema scuro') }}" aria-label="{{ __('Passa al tema chiaro') }}" title="{{ __('Passa al tema chiaro') }}">
                    <svg class="theme-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>
                    </svg>
                    <svg class="theme-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M20.8 13.3A9 9 0 0 1 10.7 3.2 9 9 0 1 0 20.8 13.3Z"/>
                    </svg>
                </button>
                @if ($legalMenu)
                    <button type="button" class="header-control info-control" data-info-toggle aria-controls="pagine-informative" aria-expanded="false" aria-label="{{ __('Informazioni legali') }}" title="{{ __('Informazioni legali') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 11v6"/>
                            <circle cx="12" cy="7.6" r="0.6" fill="currentColor"/>
                        </svg>
                    </button>
                @endif
                <button type="button" class="header-control menu-control" data-menu-toggle aria-controls="navigazione" aria-expanded="false" aria-label="{{ __('Menu principale') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
            <nav id="navigazione" class="site-navigation" data-navigation aria-label="{{ __('Navigazione principale') }}">
                @foreach ($mainMenu as $item)
                    <a href="{{ $menuUrl($item) }}" class="nav-link" @if ($isActive($item)) aria-current="page" @endif>{{ __($item['label']) }}</a>
                @endforeach
                @auth
                    <a href="{{ route('account.home') }}" data-tour="area-personale" class="button-primary" @if (request()->routeIs('account.*')) aria-current="page" @endif><x-icona nome="persona" />{{ __('Area Personale') }}</a>
                    @if (auth()->user()->hasRole('admin'))
                        <a href="{{ url('/admin') }}" class="button-primary"><x-icona nome="impostazioni" />{{ __('Amministrazione') }}</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="button-primary button-logout w-full"><x-icona nome="esci" />{{ __('Esci') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="button-primary" @if (request()->routeIs('login')) aria-current="page" @endif><x-icona nome="accedi" />{{ __('Accedi') }}</a>
                    <a href="{{ route('register') }}" data-tour="registrati" class="button-primary button-success" @if (request()->routeIs('register')) aria-current="page" @endif><x-icona nome="registrati" />{{ __('Registrati') }}</a>
                @endauth
            </nav>
            @if ($legalMenu)
                <nav id="pagine-informative" class="site-navigation info-navigation" data-info-panel aria-label="{{ __('Informazioni legali') }}">
                    @foreach ($legalMenu as $item)
                        <a href="{{ $menuUrl($item) }}" class="nav-link" @if ($isActive($item)) aria-current="page" @endif>{{ __($item['label']) }}</a>
                    @endforeach
                </nav>
            @endif
        </div>
    </header>

    <p class="sr-only" role="status" data-theme-status></p>
    <x-avviso-sito />
    <main id="contenuto" tabindex="-1" class="site-content mx-auto w-full max-w-6xl flex-1 px-4 pt-0 pb-6 sm:px-6 sm:pt-0">
        <a href="{{ route('home') }}" class="site-logo"><img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" width="900" height="444" class="home-logo" fetchpriority="high"></a>
        {{ $slot }}
    </main>

    <dialog class="share-dialog" data-share-dialog aria-labelledby="share-title"
        data-label-copy="{{ __('Copia link') }}"
        data-msg-copied="{{ __('Link copiato negli appunti.') }}"
        data-msg-failed="{{ __('Copia non riuscita: copia il link dalla barra degli indirizzi.') }}"
        data-msg-paste="{{ __('Link copiato: incollalo su :network.') }}">
        <h2 id="share-title" class="share-heading">{{ __('Condividi') }}</h2>
        <p class="share-subject" data-share-subject></p>
        <ul class="share-list" data-share-list></ul>
        <p class="sr-only" role="status" data-share-status></p>
        <button type="button" class="share-close" data-share-close>{{ __('Chiudi') }}</button>
    </dialog>
    <dialog class="foto-dialog" data-foto-dialog aria-label="{{ __('Foto profilo') }}">
        <button type="button" class="foto-dialog-close" data-foto-chiudi aria-label="{{ __('Chiudi') }}">&times;</button>
        <img src="" alt="">
    </dialog>
    <footer class="border-t border-stone-200 bg-surface">
        <div class="mx-auto max-w-6xl px-4 py-7 text-center text-sm text-stone-500 sm:px-6">
            <nav class="mb-3 flex flex-wrap justify-center gap-x-5 gap-y-1" aria-label="{{ __('Informazioni legali') }}">
                @foreach ($legalMenu as $item)
                    <a href="{{ $menuUrl($item) }}" class="underline">{{ __($item['label']) }}</a>
                @endforeach
                @if ($gtmId)
                    <button type="button" class="underline" data-cookie-settings>{{ __('Gestisci cookie') }}</button>
                @endif
                <button type="button" class="underline" data-guide-open hidden>{{ __('Guida al sito') }}</button>
            </nav>
            Copyright &copy; {{ date('Y') }} {{ config('app.name') }} | {{ __('Tutti i diritti riservati.') }}
            <br><a href="{{ route('contact.show') }}" class="underline">{{ __('Contattaci') }}</a> · <a href="mailto:info@napoliinbike.it" class="underline">info@napoliinbike.it</a>
            <x-social-links class="mt-3" />
        </div>
    </footer>
    @if ($gtmId)
        <x-cookie-banner :gtm-id="$gtmId" />
    @endif
    <x-guida-sito :auto="request()->routeIs('home', 'account.home')" :info="(bool) $legalMenu" />
</body>
</html>

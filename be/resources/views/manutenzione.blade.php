<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="color-scheme" content="light dark">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <title>{{ __('Sito in manutenzione') }} - {{ config('app.name') }}</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#faf7f2;color:#44403c;font-family:ui-sans-serif,system-ui,sans-serif;text-align:center;padding:1.5rem}
        main{width:100%;max-width:34rem;background:#fff;border:1px solid #e7e5e4;border-radius:1.25rem;padding:2.5rem 1.75rem;box-shadow:0 10px 30px rgba(68,64,60,.08)}
        .logo{display:block;margin:0 auto 1.5rem;width:100%;max-width:18rem;height:auto}
        h1{font-size:1.75rem;margin:0 0 .5rem}
        .sottotitolo{font-weight:600;margin:0 0 1rem}
        p{line-height:1.6;margin:.5rem 0}
        .ritorno{display:inline-block;margin:1rem 0 .25rem;padding:.5rem 1rem;border-radius:999px;background:#fef3c7;color:#92400e;font-weight:600}
        .sicuri{margin-top:1.25rem;padding-top:1.25rem;border-top:1px solid #e7e5e4;font-size:.95rem}
        .pulsante{display:inline-block;margin-top:1rem;padding:.65rem 1.5rem;border-radius:.6rem;background:#b45309;color:#fff;font-weight:600;text-decoration:none}
        .pulsante:hover,.pulsante:focus-visible{background:#92400e}
        @media (prefers-color-scheme:dark){
            body{background:#1c1917;color:#e7e5e4}
            main{background:#292524;border-color:#44403c;box-shadow:none}
            .logo{filter:drop-shadow(0 0 1px #fff) drop-shadow(0 0 5px rgba(255,255,255,.6))}
            .ritorno{background:#451a03;color:#fcd34d}
            .sicuri{border-color:#44403c}
            .pulsante{background:#d97706}
            .pulsante:hover,.pulsante:focus-visible{background:#b45309}
        }
    </style>
</head>
<body>
    <main>
        <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" width="900" height="444" class="logo">
        <h1>{{ __('Sito in manutenzione') }}</h1>
        <p class="sottotitolo">{{ __('Stiamo migliorando il sito per te.') }}</p>
        <p>{{ $messaggio ?: __('Stiamo effettuando un aggiornamento. Torneremo online a breve, grazie per la pazienza.') }}</p>
        @if (! empty($ritorno))
            <p class="ritorno">{{ __('Ritorno previsto') }}: {{ $ritorno }}</p>
        @endif
        <p class="sicuri">{{ __('Il tuo account e i tuoi dati sono al sicuro: non devi fare nulla.') }} {{ __('Riprova tra qualche minuto.') }}</p>
        <a class="pulsante" href="{{ url()->current() }}">{{ __('Ricarica la pagina') }}</a>
    </main>
</body>
</html>

@php($titolo = __('Qualcosa è andato storto'))
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <title>{{ $titolo }} - {{ config('app.name') }}</title>
    <style>
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#1c1917;color:#e7e5e4;font-family:ui-sans-serif,system-ui,sans-serif;text-align:center;padding:1.5rem}
        main{max-width:32rem}
        h1{font-size:1.75rem;margin:0 0 1rem}
        p{line-height:1.6;margin:.5rem 0}
        a{color:inherit}
    </style>
</head>
<body>
    <main>
        <h1>{{ $titolo }}</h1>
        <p>{{ __('Si è verificato un problema tecnico, non dipende da te. Abbiamo già registrato l\'errore: riprova tra qualche minuto.') }}</p>
        <p><a href="/">{{ __('Torna alla home') }}</a></p>
    </main>
</body>
</html>

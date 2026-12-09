<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $documents->count() === 1 ? $documents->first()['title'] : 'Documenti legali' }} - {{ config('app.name') }}</title>
    <style>
        body { font-family: Georgia, 'Times New Roman', serif; color: #111; line-height: 1.55; max-width: 800px; margin: 0 auto; padding: 1.5rem; }
        h1 { font-size: 1.8rem; margin-bottom: 0.25rem; }
        h2 { font-size: 1.3rem; margin-top: 1.5rem; }
        h3 { font-size: 1.1rem; }
        .meta { color: #555; font-size: 0.85rem; margin-bottom: 1.5rem; }
        .toolbar { margin-bottom: 1.5rem; }
        .toolbar button { font: inherit; padding: 0.6rem 1.2rem; border: 0; border-radius: 0.4rem; background: #b45309; color: #fff; cursor: pointer; }
        article + article { margin-top: 3rem; }
        a { color: inherit; }
        table { border-collapse: collapse; width: 100%; }
        td, th { border: 1px solid #999; padding: 0.3rem 0.5rem; }
        @media print {
            .toolbar { display: none; }
            body { padding: 0; max-width: none; }
            article + article { break-before: page; margin-top: 0; }
            h1, h2, h3 { break-after: avoid; }
        }
    </style>
</head>
<body>
    <div class="toolbar"><button type="button" onclick="window.print()">Stampa / Salva come PDF</button></div>
    @foreach ($documents as $document)
        <article>
            <h1>{{ $document['title'] }}</h1>
            <p class="meta">{{ config('app.name') }} · Aggiornato il {{ $document['updated_at']?->format('d/m/Y') }}</p>
            {!! $document['html'] !!}
        </article>
    @endforeach
</body>
</html>

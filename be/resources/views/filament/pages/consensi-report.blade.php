<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Report consensi</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 24px; color: #111; }
        table { border-collapse: collapse; width: 100%; margin: 12px 0; }
        th, td { border: 1px solid #999; padding: 4px 6px; text-align: left; vertical-align: top; }
        th { background: #eee; }
        code { word-break: break-all; }
        .testo { white-space: pre-wrap; border: 1px solid #ccc; padding: 8px; }
    </style>
</head>
<body>
    <h1>Report delle prove di consenso</h1>
    <p><strong>Soggetto (email):</strong> {{ $email }}<br>
       <strong>Generato il:</strong> {{ $generatedAt->format('d/m/Y H:i:s') }} UTC da {{ $generatedBy }}<br>
       <strong>Impronta SHA-256 dei dati:</strong> <code>{{ $integrity }}</code></p>

    <table>
        <thead>
            <tr><th>Data (UTC)</th><th>Consenso</th><th>Esito</th><th>Fonte</th><th>Versione testi</th><th>Hash testi</th><th>IP (troncato)</th><th>User agent</th></tr>
        </thead>
        <tbody>
        @forelse ($rows as $row)
            <tr>
                <td>{{ $row->created_at?->utc()->format('d/m/Y H:i:s') }}</td>
                <td>{{ \App\Models\ConsentLog::TYPES[$row->type] ?? $row->type }}</td>
                <td>{{ $row->granted ? 'concesso' : 'revocato' }}</td>
                <td>{{ $row->source }}</td>
                <td>{{ $row->document_version ?? '-' }}</td>
                <td><code>{{ $row->document_hash ? substr($row->document_hash, 0, 12) : '-' }}</code></td>
                <td>{{ $row->ip_truncated ?? '-' }}</td>
                <td>{{ $row->user_agent ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="8">Nessuna prova di consenso trovata per questo indirizzo.</td></tr>
        @endforelse
        </tbody>
    </table>
    <p>Le righe con fonte «backfill» derivano dai dati raccolti prima dell'introduzione del registro: non hanno IP, user agent e copia del testo.</p>

    @foreach ($snapshots as $snapshot)
        <h2>Testi legali in vigore (versione {{ $snapshot['version'] }})</h2>
        <p>Hash completo: <code>{{ $snapshot['hash'] }}</code></p>
        @foreach ($snapshot['pages'] as $page)
            <h3>{{ $page['title'] ?? $page['slug'] }} ({{ $page['slug'] }})</h3>
            <div class="testo">{{ trim(strip_tags($page['content'] ?? '')) }}</div>
        @endforeach
    @endforeach
</body>
</html>

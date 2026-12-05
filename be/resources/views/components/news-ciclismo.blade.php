@php($news = \App\Support\CyclingNews::latest())
@if ($news !== [])
    <section class="news-box mt-7 sm:mt-11" aria-labelledby="titolo-news">
        <h2 id="titolo-news" class="mb-4 text-2xl font-semibold">{{ __('Notizie dal mondo del ciclismo') }}</h2>
        <ul class="content-panel news-list">
            @foreach ($news as $item)
                <li>
                    <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer" class="news-title">{{ $item['title'] }}</a>
                    <span class="news-meta">{{ $item['source'] }}@if ($item['date']) · {{ \Carbon\CarbonImmutable::createFromTimestamp($item['date'], config('app.timezone'))->translatedFormat('j F Y, H:i') }}@endif</span>
                </li>
            @endforeach
        </ul>
        <p class="mt-2 text-xs text-stone-500">{{ __('Fonti: :fonti. I link si aprono sui siti originali.', ['fonti' => implode(', ', array_keys(\App\Support\CyclingNews::feeds()))]) }}</p>
    </section>
@endif

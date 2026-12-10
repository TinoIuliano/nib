@props(['sponsors'])

<ul class="sponsor-grid">
    @foreach ($sponsors as $sponsor)
        <li>
            <a href="{{ $sponsor->url }}" target="_blank" rel="sponsored noopener noreferrer" class="sponsor-logo">
                <img src="{{ $sponsor->logoUrl() }}" @if ($sponsor->logoSrcset()) srcset="{{ $sponsor->logoSrcset() }}" sizes="(min-width: 640px) 12rem, 40vw" @endif alt="{{ $sponsor->name }}" loading="lazy" decoding="async">
            </a>
        </li>
    @endforeach
</ul>

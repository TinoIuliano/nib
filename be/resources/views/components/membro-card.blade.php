@props(['member', 'full' => true, 'ruolo' => null, 'strava' => null])

@php
    $fullName = $member->displayName();
    $mostraStrava = $strava ?? $full;
@endphp
<li {{ $attributes->class(['team-card']) }}>
    @if ($member->avatar_path)
        <button type="button" class="avatar-open" data-foto-intera="{{ $member->avatarUrl() }}" data-foto-alt="{{ __('Foto di :nome', ['nome' => $fullName]) }}" aria-label="{{ __('Ingrandisci la foto di :nome', ['nome' => $fullName]) }}">
            <img src="{{ $member->avatarUrl(240) }}" alt="" class="team-avatar" width="96" height="96" loading="lazy">
        </button>
    @else
        <span class="team-avatar profile-avatar-empty" aria-hidden="true"><x-icona nome="persona" /></span>
    @endif
    <h2>{{ $fullName }}</h2>
    @if ($ruolo)
        <p class="team-role">{{ $ruolo }}</p>
    @endif
    @if ($full)
        <dl>
            <div><dt>{{ __('Email') }}</dt><dd><a href="mailto:{{ $member->email }}">{{ $member->email }}</a></dd></div>
            @if ($member->phone)
                <div><dt>{{ __('Telefono') }}</dt><dd><a href="tel:{{ preg_replace('/[^\d+]/', '', $member->phone) }}">{{ $member->phone }}</a></dd></div>
            @endif
            @if ($member->age)
                <div><dt>{{ __('Età') }}</dt><dd>{{ $member->age }} {{ __('anni') }}</dd></div>
            @endif
            @if ($member->weight)
                <div><dt>{{ __('Peso') }}</dt><dd>{{ str_replace('.', ',', rtrim(rtrim(number_format($member->weight, 1, '.', ''), '0'), '.')) }} kg</dd></div>
            @endif
        </dl>
    @endif
    @if ($mostraStrava && $member->strava_url)
        <a href="{{ $member->strava_url }}" target="_blank" rel="noopener noreferrer" class="strava-link">
            <x-social-icon network="strava" class="h-5 w-5" />
            <span>{{ __('Profilo Strava') }}</span>
            <svg class="strava-link-freccia" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
            <span class="sr-only">{{ __('(si apre in una nuova scheda)') }}</span>
        </a>
    @endif
</li>
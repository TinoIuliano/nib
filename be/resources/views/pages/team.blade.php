<x-layouts.app :title="$page->title">
    <section class="page-intro mb-8">
        <h1>{{ $page->title }}</h1>
        <p>{{ trans_choice(':count socio attivo|:count soci attivi', $members->count()) }}</p>
    </section>

    @if ($members->isEmpty())
        <div class="content-panel">
            <p class="text-center text-lg">{{ __('Nessun profilo attivo.') }}</p>
        </div>
    @else
        <ul class="team-grid" role="list">
            @foreach ($members as $member)
                @php
                    $fullName = trim($member->first_name.' '.$member->last_name) ?: $member->name;
                @endphp
                <li class="team-card">
                    @if ($member->avatar_path)
                        <img src="{{ $member->avatarUrl(240) }}" alt="{{ __('Foto di :nome', ['nome' => $fullName]) }}" class="team-avatar" width="96" height="96" loading="lazy">
                    @else
                        <span class="team-avatar profile-avatar-empty" aria-hidden="true"><x-icona nome="persona" /></span>
                    @endif
                    <h2>{{ $fullName }}</h2>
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
                        @if ($member->strava_url)
                            <div><dt>{{ __('Strava') }}</dt><dd><a href="{{ $member->strava_url }}" target="_blank" rel="noopener noreferrer">{{ __('Profilo Strava') }}</a></dd></div>
                        @endif
                    </dl>
                </li>
            @endforeach
        </ul>
    @endif
</x-layouts.app>

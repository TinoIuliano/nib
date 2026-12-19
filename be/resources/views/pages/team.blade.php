<x-layouts.app :title="$page->title">
    <section class="page-intro mb-8">
        <h1>{{ $page->title }}</h1>
        <p>{{ trans_choice(':count socio attivo|:count soci attivi', $members->count()) }}</p>
        @if ($intro = config('menu.cards.'.$page->slug.'.intro'))
            <p>{{ __($intro) }}</p>
        @endif
    </section>

    @if ($page->images->isNotEmpty())
        <div class="content-panel mb-8"><x-pagina-immagini :page="$page" /></div>
    @endif

    @if ($members->isEmpty())
        <div class="content-panel">
            <p class="text-center text-lg">{{ __('Nessun profilo attivo.') }}</p>
        </div>
    @else
        <ul class="team-grid" role="list">
            @foreach ($members as $member)
                <x-membro-card :member="$member" :full="auth()->check()" :strava="true" :ruolo="auth()->check() ? ($member->hasRole('presidente') ? __('Presidente') : ($member->hasRole('consigliere') ? __('Consigliere') : null)) : null" />
            @endforeach
        </ul>
    @endif
</x-layouts.app>
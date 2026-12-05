<x-layouts.app :title="$page->title">
    <section class="page-intro mb-8">
        <h1>{{ $page->title }}</h1>
    </section>

    @if ($page->images->isNotEmpty() || filled(strip_tags((string) $page->content)))
        <div class="content-panel mb-8 space-y-4">
            <x-pagina-immagini :page="$page" />
            <div class="space-y-3">
                {!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($page->content)->toHtml() !!}
            </div>
        </div>
    @endif

    <section class="org-chart" aria-labelledby="org-title">
        <h2 id="org-title" class="org-title">{{ __('Direttivo') }}</h2>

        <ul class="org-president" role="list">
            @if ($president)
                <x-membro-card :member="$president" :full="auth()->check()" :ruolo="__('Presidente')" />
            @else
                <li class="team-card team-card-empty"><p class="team-role">{{ __('Presidente') }}</p><p>{{ __('Da nominare') }}</p></li>
            @endif
        </ul>

        @if ($councillors->isNotEmpty())
            <ul class="org-councillors" role="list">
                @foreach ($councillors as $member)
                    <x-membro-card :member="$member" :full="auth()->check()" :ruolo="__('Consigliere')" />
                @endforeach
            </ul>
        @endif
    </section>
</x-layouts.app>
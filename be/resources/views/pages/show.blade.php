<x-layouts.app :title="$page->title">
    <section class="page-intro mb-8">
        <h1>{{ $page->title }}</h1>
    </section>

    <div class="content-panel">
        @if (filled(strip_tags((string) $page->content)))
            <div class="space-y-3">
                {!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($page->content)->toHtml() !!}
            </div>
        @else
            <p class="text-center text-lg">{{ __('Resta connesso, arriverà a breve.') }}</p>
        @endif
    </div>
</x-layouts.app>

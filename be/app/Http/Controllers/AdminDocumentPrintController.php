<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Illuminate\View\View;

class AdminDocumentPrintController extends Controller
{
    /** Pagina di stampa di un documento legale (o di tutti con lo slug «tutti»). */
    public function __invoke(string $slug): View
    {
        $query = Page::whereIn('slug', Page::LEGAL_SLUGS)->orderBy('title');
        $pages = $slug === 'tutti' ? $query->get() : $query->where('slug', $slug)->get();
        abort_if($pages->isEmpty(), 404);

        $documents = $pages->map(fn (Page $page) => [
            'title' => $page->title,
            'html' => RichContentRenderer::make($page->content)->toHtml(),
            'updated_at' => $page->updated_at,
        ]);

        return view('documenti-stampa', ['documents' => $documents]);
    }
}

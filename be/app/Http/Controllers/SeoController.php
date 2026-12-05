<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    // Solo le pagine pubbliche: i giri, l'area personale e l'amministrazione richiedono il login
    public function robots(): Response
    {
        $body = "User-agent: *\n"
            ."Disallow: /admin\n"
            ."Disallow: /area-personale\n"
            ."Disallow: /giri\n"
            ."Disallow: /storico-giri\n"
            ."Disallow: /accedi\n"
            ."Disallow: /registrati\n"
            ."Disallow: /password-dimenticata\n\n"
            .'Sitemap: '.route('sitemap')."\n";

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        $urls = [['loc' => route('home')]];

        foreach (Page::where('is_visible', true)->where('login_required', false)->orderBy('position')->get(['slug', 'route_name', 'updated_at']) as $page) {
            $urls[] = ['loc' => $page->route_name ? route($page->route_name) : route('pages.show', $page->slug), 'lastmod' => $page->updated_at];
        }

        return response(view('sitemap', ['urls' => $urls])->render(), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}

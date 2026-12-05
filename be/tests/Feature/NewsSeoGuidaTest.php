<?php

namespace Tests\Feature;

use App\Filament\Resources\NewsFeeds\Pages\CreateNewsFeed;
use App\Models\NewsFeed;
use App\Models\Page;
use App\Models\User;
use App\Support\CyclingNews;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class NewsSeoGuidaTest extends TestCase
{
    use RefreshDatabase;

    private function feed(string $prefisso, int $quante, string $primoGiorno = '05 Dec 2026'): string
    {
        $items = '';

        for ($i = 1; $i <= $quante; $i++) {
            $items .= "<item><title><![CDATA[{$prefisso} notizia {$i}]]></title><link>https://example.org/{$prefisso}/{$i}</link><pubDate>".date('r', strtotime($primoGiorno) - $i * 3600).'</pubDate></item>';
        }

        return '<?xml version="1.0"?><rss version="2.0"><channel><title>t</title>'.$items.'</channel></rss>';
    }

    public function test_notizie_unite_per_data_e_limitate_a_10(): void
    {
        Cache::flush();
        Http::fake([
            'www.cicloweb.it/*' => Http::response($this->feed('A', 8)),
            'www.bikeitalia.it/*' => Http::response($this->feed('B', 8, '04 Dec 2026')),
            'www.cyclinside.it/*' => Http::response('non e xml', 200),
        ]);

        $news = CyclingNews::latest();

        $this->assertCount(10, $news);
        $this->assertSame('A notizia 1', $news[0]['title']);
        $this->assertSame('Cicloweb', $news[0]['source']);
    }

    public function test_home_e_area_personale_mostrano_le_notizie(): void
    {
        Cache::flush();
        Http::fake(['www.cicloweb.it/*' => Http::response($this->feed('Tour', 3))]);

        $this->get(route('home'))->assertOk()->assertSee('Notizie dal mondo del ciclismo')->assertSee('Tour notizia 1');
        $this->actingAs(User::factory()->create())->get(route('account.home'))->assertOk()->assertSee('Tour notizia 2');
    }

    public function test_feed_non_raggiungibili_non_rompono_la_pagina(): void
    {
        Cache::flush();

        $this->get(route('home'))->assertOk()->assertDontSee('Notizie dal mondo del ciclismo');
    }

    public function test_sitemap_e_robots(): void
    {
        Page::create(['title' => 'Pagina pubblica', 'slug' => 'pubblica', 'is_visible' => true]);
        Page::create(['title' => 'Nascosta', 'slug' => 'nascosta', 'is_visible' => false]);
        Page::create(['title' => 'Storico', 'slug' => 'storico', 'route_name' => 'rides.history', 'login_required' => true, 'is_visible' => true]);

        $this->get('/sitemap.xml')->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('home'), false)
            ->assertSee(route('pages.show', 'pubblica'), false)
            ->assertSee(route('events.index'), false)
            ->assertSee(route('races.index'), false)
            ->assertDontSee('nascosta')
            ->assertDontSee('storico-giri')
            ->assertDontSee('/pagine/squadra');

        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: '.route('sitemap'), false)->assertSee('Disallow: /admin');
    }

    public function test_admin_aggiunge_un_feed_e_disattiva_gli_altri(): void
    {
        Cache::flush();
        Role::findOrCreate('admin');
        $this->actingAs(tap(User::factory()->create(), fn (User $u) => $u->assignRole('admin')));

        Livewire::test(CreateNewsFeed::class)
            ->fillForm(['name' => 'Mio feed', 'url' => 'https://feed.example.it/rss', 'is_active' => true])
            ->call('create')
            ->assertHasNoFormErrors();

        Livewire::test(CreateNewsFeed::class)
            ->fillForm(['name' => 'Errato', 'url' => 'non-un-url'])
            ->call('create')
            ->assertHasFormErrors(['url']);

        NewsFeed::where('name', '!=', 'Mio feed')->update(['is_active' => false]);
        Http::fake(['feed.example.it/*' => Http::response($this->feed('Mio', 2))]);

        $news = CyclingNews::latest();

        $this->assertCount(2, $news);
        $this->assertSame('Mio feed', $news[0]['source']);
    }

    public function test_guida_al_sito_presente(): void
    {
        $this->get(route('home'))->assertSee('Ti serve una mano?')->assertSee('data-guide-open', false);
    }
}

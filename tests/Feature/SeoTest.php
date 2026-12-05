<?php

namespace Tests\Feature;

use Database\Seeders\SoulensisCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SoulensisCatalogSeeder::class);
    }

    public function test_pages_print_meta_tags_for_search_and_link_previews(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('<meta property="og:image" content="'.url('/images/og-image.jpg').'">', false)
            ->assertSee('<meta name="robots" content="index, follow">', false)
            ->assertSee('Soulensis - Lensa Tempel Korektif', false);

        $this->get('/products/classic-oval')->assertOk()
            ->assertSee('<meta property="og:type" content="product">', false)
            ->assertSee('<title inertia>Classic Oval - Soulensis</title>', false)
            ->assertSee('"@type":"Product"', false)
            ->assertSee('"priceCurrency":"IDR"', false);

        $this->get('/halaman/kebijakan-privasi')->assertSee('<title inertia>Kebijakan Privasi - Soulensis</title>', false);

        $this->get('/track-order')->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_sitemap_and_robots(): void
    {
        $this->get('/sitemap.xml')->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('products.show', 'classic-oval'), false)
            ->assertSee(route('pages.show', 'pengembalian'), false);

        $this->get('/robots.txt')->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap: '.url('/sitemap.xml'));
    }
}

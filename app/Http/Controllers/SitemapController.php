<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Product;
use Illuminate\Http\Response;

/**
 * sitemap.xml and robots.txt, built from the current domain so they stay correct after moving hosts.
 */
class SitemapController extends Controller
{
    public function sitemap(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'lastmod' => null, 'priority' => '1.0'],
            ['loc' => route('products.index'), 'lastmod' => null, 'priority' => '0.9'],
        ])
            ->merge(Product::where('is_active', true)->orderBy('sort_order')->get()->map(fn (Product $product) => [
                'loc' => route('products.show', $product->slug),
                'lastmod' => $product->updated_at?->toAtomString(),
                'priority' => '0.9',
            ]))
            ->merge(Page::where('is_active', true)->orderBy('sort_order')->get()->map(fn (Page $page) => [
                'loc' => route('pages.show', $page->slug),
                'lastmod' => $page->updated_at?->toAtomString(),
                'priority' => '0.5',
            ]));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $url) {
            $xml .= '  <url><loc>'.e($url['loc']).'</loc>'
                .($url['lastmod'] ? '<lastmod>'.$url['lastmod'].'</lastmod>' : '')
                .'<priority>'.$url['priority'].'</priority></url>'."\n";
        }
        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $admin = trim(config('soulensis.admin.path', 'admin'), '/');

        $lines = [
            'User-agent: *',
            'Disallow: /'.$admin,
            'Disallow: /cart',
            'Disallow: /checkout',
            'Disallow: /track-order',
            '',
            'Sitemap: '.url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}

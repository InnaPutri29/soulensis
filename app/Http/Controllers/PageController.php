<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Policy/info pages: /halaman/{slug}.
 */
class PageController extends Controller
{
    public function show(string $slug): Response
    {
        $page = Page::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $locale = app()->getLocale();

        return Inertia::render('Pages/Show', [
            'page' => [
                'slug' => $page->slug,
                'title' => $page->localizedTitle($locale),
                'html' => $page->bodyHtml($locale),
                'updated_at' => $page->updated_at?->toDateString(),
            ],
        ]);
    }
}

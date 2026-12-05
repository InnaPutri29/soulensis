<?php

namespace App\Support;

use App\Models\SiteContent;
use Illuminate\Support\Str;

/**
 * Meta tags for search engines and link previews (WhatsApp, Instagram, Facebook, X).
 * The page is rendered in the browser, so these are printed by app.blade.php from the "seo" prop.
 */
class Seo
{
    /**
     * @return array{title: string, description: string, image: string, url: string, type: string, site_name: string, locale: string, robots: string}
     */
    public static function make(?string $title = null, ?string $description = null, ?string $image = null, string $type = 'website'): array
    {
        $locale = app()->getLocale();
        $siteTitle = self::text('seo.title', $locale);

        return [
            'title' => $title ? "{$title} - Soulensis" : $siteTitle,
            'description' => Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($description ?: self::text('seo.description', $locale)))), 160),
            'image' => self::absolute($image ?: '/images/og-image.jpg'),
            'url' => url()->current(),
            'type' => $type,
            'site_name' => 'Soulensis',
            'locale' => $locale === 'en' ? 'en_US' : 'id_ID',
            // Personal pages (cart, checkout, order tracking) stay out of search results.
            'robots' => request()->is('cart*', 'checkout*', 'track-order*') ? 'noindex, nofollow' : 'index, follow',
        ];
    }

    private static function text(string $key, string $locale): string
    {
        return SiteContent::overrides($locale)[$key] ?? __($key);
    }

    private static function absolute(string $path): string
    {
        return Str::startsWith($path, ['http://', 'https://']) ? $path : url($path);
    }
}

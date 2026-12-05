<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Policy/info page (terms, privacy, returns, contact) written in Markdown by the admin.
 */
class Page extends Model
{
    private const LINKS_CACHE = 'pages.links';

    protected $fillable = ['slug', 'title_id', 'title_en', 'body_id', 'body_en', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::LINKS_CACHE));
        static::deleted(fn () => Cache::forget(self::LINKS_CACHE));
    }

    public function localizedTitle(string $locale): string
    {
        return $locale === 'en' && filled($this->title_en) ? $this->title_en : $this->title_id;
    }

    /**
     * Markdown to safe HTML (raw HTML in the source is stripped, unsafe links dropped).
     */
    public function bodyHtml(string $locale): string
    {
        $markdown = $locale === 'en' && filled($this->body_en) ? $this->body_en : $this->body_id;

        return Str::markdown($markdown, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
    }

    /**
     * Footer links for active pages.
     *
     * @return list<array{slug: string, title: string}>
     */
    public static function footerLinks(string $locale): array
    {
        $pages = Cache::rememberForever(self::LINKS_CACHE, fn () => static::where('is_active', true)
            ->orderBy('sort_order')->orderBy('id')
            ->get(['slug', 'title_id', 'title_en'])
            ->map(fn (self $page) => ['slug' => $page->slug, 'id' => $page->title_id, 'en' => $page->title_en])
            ->all());

        return array_map(fn (array $page) => [
            'slug' => $page['slug'],
            'title' => $locale === 'en' && filled($page['en']) ? $page['en'] : $page['id'],
        ], $pages);
    }
}

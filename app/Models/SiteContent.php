<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Admin override of a storefront text key (same keys as lang/*.json). An empty value falls back to the
 * lang file default. The special key "_marquee" holds the marquee phrase list as JSON.
 */
class SiteContent extends Model
{
    public const MARQUEE_KEY = '_marquee';

    private const CACHE_KEY = 'site_contents.all';

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['key', 'value_id', 'value_en'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * All rows keyed by key, cached until an admin saves.
     *
     * @return array<string, array{id: ?string, en: ?string}>
     */
    public static function allCached(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => static::query()->get()
            ->mapWithKeys(fn (self $row) => [$row->key => ['id' => $row->value_id, 'en' => $row->value_en]])
            ->all());
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Text overrides for one locale (only keys the admin actually filled in for that language).
     *
     * @return array<string, string>
     */
    public static function overrides(string $locale): array
    {
        $field = $locale === 'en' ? 'en' : 'id';

        return collect(static::allCached())
            ->reject(fn ($value, string $key) => str_starts_with($key, '_'))
            ->map(fn (array $value) => $value[$field])
            ->filter(fn ($value) => filled($value))
            ->all();
    }

    /**
     * Marquee phrases for a locale, or null when the admin has not customised them.
     *
     * @return list<string>|null
     */
    public static function marquee(string $locale): ?array
    {
        $raw = static::allCached()[self::MARQUEE_KEY]['id'] ?? null;
        $items = $raw ? json_decode($raw, true) : null;

        if (! is_array($items) || $items === []) {
            return null;
        }

        return collect($items)
            ->map(fn (array $item) => $locale === 'en' && filled($item['en'] ?? null) ? $item['en'] : ($item['id'] ?? ''))
            ->filter(fn ($text) => filled($text))
            ->values()
            ->all();
    }
}

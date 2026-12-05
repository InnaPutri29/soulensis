<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * Stick-on corrective lens product model with bilingual storefront copy.
 */
class Product extends Model
{
    protected $fillable = [
        'slug',
        'lens_type',
        'correction_type',
        'name_id',
        'name_en',
        'tagline_id',
        'tagline_en',
        'description_id',
        'description_en',
        'placement_guide_id',
        'placement_guide_en',
        'base_price',
        'images',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'images' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('diopter_value');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Resolve localized field value with Indonesian fallback.
     */
    public function localized(string $field, string $locale = 'id'): ?string
    {
        $suffix = $locale === 'en' ? 'en' : 'id';

        return $this->{"{$field}_{$suffix}"} ?? $this->{"{$field}_id"};
    }

    /**
     * Public URLs for product photos: admin uploads live on the public disk
     * ("products/x.jpg" -> "/storage/products/x.jpg"); absolute paths pass through.
     *
     * @return array<int, string>
     */
    public function imageUrls(): array
    {
        return collect($this->images ?? [])
            ->filter()
            ->map(fn (string $path) => Str::startsWith($path, ['/', 'http://', 'https://']) ? $path : '/storage/'.ltrim($path, '/'))
            ->values()
            ->all();
    }

    /**
     * Short storefront name, e.g. "Soulensis Classic Oval (Minus / Myopia)" -> "Classic Oval".
     */
    public function shortName(string $locale = 'id'): string
    {
        $name = preg_replace('/^Soulensis\s+/i', '', (string) $this->localized('name', $locale));

        return trim((string) preg_replace('/\s*\(.*\)\s*$/', '', $name));
    }
}

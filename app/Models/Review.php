<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Customer review categorized by compatible eyewear type.
 */
class Review extends Model
{
    protected $fillable = [
        'product_id',
        'order_id',
        'reviewer_name',
        'eyewear_type',
        'rating',
        'comment_id',
        'comment_en',
        'is_verified',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_verified' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Comment in the visitor's language, falling back to Indonesian when no translation exists.
     */
    public function localizedComment(string $locale): string
    {
        return $locale === 'en' && filled($this->comment_en) ? $this->comment_en : $this->comment_id;
    }

    /**
     * Shape shared by the storefront (home + product page).
     *
     * @return array<string, mixed>
     */
    public function toStorefront(string $locale): array
    {
        return [
            'id' => $this->id,
            'reviewer_name' => $this->reviewer_name,
            'eyewear_type' => $this->eyewear_type,
            'rating' => $this->rating,
            'comment' => $this->localizedComment($locale),
            'is_verified' => $this->is_verified,
            'product_name' => $this->product?->shortName($locale),
            'created_at' => $this->created_at?->toDateString(),
        ];
    }
}

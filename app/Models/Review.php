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
}

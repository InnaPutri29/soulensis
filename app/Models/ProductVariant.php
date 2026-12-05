<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Individual diopter SPH variant stocked per single lens piece (OS/OD).
 */
class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'sku',
        'diopter_label',
        'diopter_value',
        'stock',
        'low_stock_threshold',
        'price_adjustment',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'diopter_value' => 'decimal:2',
            'stock' => 'integer',
            'low_stock_threshold' => 'integer',
            'price_adjustment' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function isLowStock(): bool
    {
        return $this->stock <= $this->low_stock_threshold;
    }
}

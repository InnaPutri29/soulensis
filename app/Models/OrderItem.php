<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Immutable snapshot of an ordered lens pair with OS/OD diopter labels.
 */
class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'left_variant_id',
        'right_variant_id',
        'product_name',
        'left_diopter_label',
        'right_diopter_label',
        'same_power',
        'quantity',
        'unit_price',
        'total_price',
    ];

    protected function casts(): array
    {
        return [
            'same_power' => 'boolean',
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function leftVariant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'left_variant_id');
    }

    public function rightVariant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'right_variant_id');
    }
}

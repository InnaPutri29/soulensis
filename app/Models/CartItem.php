<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Cart line item pairing a left-eye (OS) and right-eye (OD) lens variant.
 */
class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'product_id',
        'left_variant_id',
        'right_variant_id',
        'same_power',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'same_power' => 'boolean',
            'quantity' => 'integer',
        ];
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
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

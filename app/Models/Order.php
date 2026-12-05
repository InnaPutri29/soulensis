<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Customer checkout order with payment and fulfillment lifecycle tracking.
 */
class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'voucher_id',
        'voucher_code',
        'customer_name',
        'customer_phone',
        'customer_email',
        'locale',
        'shipping_address',
        'province_name',
        'city_name',
        'city_code',
        'postal_code',
        'courier_code',
        'courier_service',
        'estimated_delivery',
        'shipping_cost',
        'subtotal',
        'discount_amount',
        'total_amount',
        'payment_method',
        'payment_status',
        'order_status',
        'snap_token',
        'payment_url',
        'tracking_number',
        'notes',
        'paid_at',
        'shipped_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'shipping_cost' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'shipped_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(OrderStatusLog::class)->orderByDesc('created_at')->orderByDesc('id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Only delivered (completed) orders may leave reviews.
     */
    public function canBeReviewed(): bool
    {
        return $this->order_status === 'completed';
    }
}

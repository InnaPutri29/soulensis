<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Bilingual timeline event log displayed on the public order tracking page.
 */
class OrderStatusLog extends Model
{
    protected $fillable = [
        'order_id',
        'status',
        'title_id',
        'title_en',
        'description_id',
        'description_en',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

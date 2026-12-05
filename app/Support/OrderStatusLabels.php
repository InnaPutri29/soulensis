<?php

namespace App\Support;

/**
 * Indonesian admin labels and badge colors for order/payment lifecycle statuses.
 */
final class OrderStatusLabels
{
    public const PAYMENT = [
        'pending' => 'Belum Bayar',
        'paid' => 'Lunas',
        'expired' => 'Kedaluwarsa',
        'failed' => 'Gagal',
    ];

    public const ORDER = [
        'awaiting_payment' => 'Menunggu Pembayaran',
        'processing' => 'Sedang Dikemas',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    public const COLORS = [
        'pending' => 'gray',
        'paid' => 'success',
        'expired' => 'danger',
        'failed' => 'danger',
        'awaiting_payment' => 'gray',
        'processing' => 'warning',
        'shipped' => 'info',
        'completed' => 'success',
        'cancelled' => 'danger',
    ];

    public static function payment(?string $status): string
    {
        return self::PAYMENT[$status] ?? (string) $status;
    }

    public static function order(?string $status): string
    {
        return self::ORDER[$status] ?? (string) $status;
    }

    public static function color(?string $status): string
    {
        return self::COLORS[$status] ?? 'gray';
    }
}

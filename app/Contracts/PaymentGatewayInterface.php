<?php

namespace App\Contracts;

use App\Models\Order;

/**
 * Contract for payment gateway drivers (local mock simulator or Midtrans Snap).
 */
interface PaymentGatewayInterface
{
    /**
     * Create a Snap/payment transaction for the given order.
     *
     * @return array{snap_token: string, payment_url: ?string, driver: string}
     */
    public function createTransaction(Order $order): array;

    /**
     * Verify the authenticity of an incoming payment webhook payload.
     */
    public function verifySignature(array $payload): bool;
}

<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Order;
use Illuminate\Support\Str;

/**
 * Local sandbox payment adapter allowing full end-to-end checkout & webhook testing offline.
 */
class MockPaymentGateway implements PaymentGatewayInterface
{
    public function createTransaction(Order $order): array
    {
        $token = 'MOCK-SNAP-'.$order->order_number.'-'.Str::upper(Str::random(6));

        return [
            'snap_token' => $token,
            'payment_url' => route('checkout.mock-pay.show', ['order' => $order->order_number], false),
            'driver' => 'mock',
        ];
    }

    public function verifySignature(array $payload): bool
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$this->serverKey());

        return hash_equals($expected, $signatureKey);
    }

    /**
     * Helper to generate a valid SHA-512 webhook signature for local simulation/tests.
     */
    public function generateSignature(Order $order, string $statusCode = '200'): string
    {
        $grossAmount = number_format((float) $order->total_amount, 2, '.', '');

        return hash('sha512', $order->order_number.$statusCode.$grossAmount.$this->serverKey());
    }

    private function serverKey(): string
    {
        return (string) (config('soulensis.payment.midtrans.server_key') ?: 'soulensis-mock-server-key');
    }
}

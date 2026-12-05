<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Midtrans Snap production/sandbox adapter with SHA-512 webhook signature validation.
 */
class MidtransPaymentGateway implements PaymentGatewayInterface
{
    public function createTransaction(Order $order): array
    {
        $serverKey = (string) config('soulensis.payment.midtrans.server_key');

        if ($serverKey === '') {
            throw new RuntimeException('MIDTRANS_SERVER_KEY is not configured.');
        }

        $endpoint = config('soulensis.payment.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $order->loadMissing('items');

        $payload = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) round((float) $order->total_amount),
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'email' => $order->customer_email,
                'phone' => $order->customer_phone,
                'shipping_address' => [
                    'first_name' => $order->customer_name,
                    'phone' => $order->customer_phone,
                    'address' => $order->shipping_address,
                    'city' => $order->city_name,
                    'postal_code' => $order->postal_code,
                    'country_code' => 'IDN',
                ],
            ],
        ];

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->post($endpoint, $payload);

        if ($response->failed()) {
            throw new RuntimeException('Midtrans Snap error: '.$response->body());
        }

        $data = $response->json();

        return [
            'snap_token' => (string) ($data['token'] ?? ''),
            'payment_url' => $data['redirect_url'] ?? null,
            'driver' => 'midtrans',
        ];
    }

    public function verifySignature(array $payload): bool
    {
        $serverKey = (string) config('soulensis.payment.midtrans.server_key');
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($serverKey === '' || $orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        return hash_equals($expected, $signatureKey);
    }
}

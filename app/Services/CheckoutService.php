<?php

namespace App\Services;

use App\Contracts\PaymentGatewayInterface;
use App\Contracts\ShippingCalculatorInterface;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Models\ProductVariant;
use App\Models\Voucher;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Handles atomic order creation (with row-level lockForUpdate anti-oversell),
 * verified payment webhook transitions, and fulfillment status updates.
 */
class CheckoutService
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly PaymentGatewayInterface $paymentGateway,
        private readonly ShippingCalculatorInterface $shippingCalculator,
        private readonly OrderNotifier $notifier,
    ) {}

    /**
     * Atomically convert a shopping cart into an order, locking variant rows to prevent overselling.
     *
     * @param  array<string, mixed>  $customerData
     */
    public function placeOrder(Cart $cart, array $customerData): Order
    {
        $selectedRate = $this->resolveSelectedShippingRate(
            (string) $customerData['city_code'],
            (string) $customerData['courier_service'],
            $customerData['postal_code'] ?? null
        );

        $destination = collect($this->shippingCalculator->destinations())
            ->firstWhere('city_code', (string) $customerData['city_code']);

        $order = DB::transaction(function () use ($cart, $customerData, $selectedRate, $destination): Order {
            $cart->load(['items.product', 'voucher']);

            if ($cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang belanja masih kosong.',
                ]);
            }

            $variantIds = $cart->items
                ->flatMap(fn ($item) => [$item->left_variant_id, $item->right_variant_id])
                ->unique()
                ->sort()
                ->values()
                ->all();

            // Lock variants in deterministic ascending ID order to avoid deadlocks.
            $variants = ProductVariant::with('product')
                ->whereIn('id', $variantIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $demand = [];
            foreach ($cart->items as $item) {
                $demand[$item->left_variant_id] = ($demand[$item->left_variant_id] ?? 0) + $item->quantity;
                $demand[$item->right_variant_id] = ($demand[$item->right_variant_id] ?? 0) + $item->quantity;
            }

            foreach ($demand as $variantId => $neededPieces) {
                $variant = $variants->get($variantId);

                if (! $variant || ! $variant->is_active || ! $variant->product?->is_active) {
                    throw ValidationException::withMessages([
                        'stock' => 'Salah satu varian lensa sudah tidak tersedia.',
                    ]);
                }

                if ($variant->stock < $neededPieces) {
                    throw ValidationException::withMessages([
                        'stock' => "Stok dioptri {$variant->diopter_label} tidak mencukupi (tersedia {$variant->stock} keping).",
                    ]);
                }
            }

            foreach ($demand as $variantId => $neededPieces) {
                $variants->get($variantId)->decrement('stock', $neededPieces);
            }

            $subtotal = 0.0;
            $orderItemsPayload = [];

            foreach ($cart->items as $item) {
                $left = $variants->get($item->left_variant_id);
                $right = $variants->get($item->right_variant_id);
                $product = $left->product;

                $unitPrice = $this->cartService->pairUnitPrice($product, $left, $right);
                $lineTotal = round($unitPrice * $item->quantity, 2);
                $subtotal += $lineTotal;

                $orderItemsPayload[] = [
                    'product_id' => $product->id,
                    'left_variant_id' => $left->id,
                    'right_variant_id' => $right->id,
                    'product_name' => $product->name_id,
                    'left_diopter_label' => $left->diopter_label,
                    'right_diopter_label' => $right->diopter_label,
                    'same_power' => $left->id === $right->id,
                    'quantity' => $item->quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $lineTotal,
                ];
            }

            $subtotal = round($subtotal, 2);
            $discountAmount = 0.0;
            $voucherId = null;
            $voucherCode = null;

            if ($cart->voucher_id) {
                $voucher = Voucher::whereKey($cart->voucher_id)->lockForUpdate()->first();
                if ($voucher && $voucher->isCurrentlyValid($subtotal)) {
                    $discountAmount = $voucher->calculateDiscount($subtotal);
                    if ($discountAmount > 0) {
                        $voucherId = $voucher->id;
                        $voucherCode = $voucher->code;
                        $voucher->increment('used_count');
                    }
                }
            }

            $shippingCost = (float) $selectedRate['cost'];
            $totalAmount = max(0.0, round($subtotal - $discountAmount + $shippingCost, 2));

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => $cart->user_id,
                'voucher_id' => $voucherId,
                'voucher_code' => $voucherCode,
                'customer_name' => $customerData['customer_name'],
                'customer_phone' => $customerData['customer_phone'],
                'customer_email' => $customerData['customer_email'],
                'locale' => app()->getLocale(),
                'shipping_address' => $customerData['shipping_address'],
                'province_name' => $destination['province_name'] ?? ($customerData['province_name'] ?? ''),
                'city_name' => $destination['city_name'] ?? ($customerData['city_name'] ?? ''),
                'city_code' => (string) $customerData['city_code'],
                'postal_code' => $customerData['postal_code'] ?? ($destination['postal_code'] ?? null),
                'courier_code' => $selectedRate['courier_code'],
                'courier_service' => $selectedRate['service'],
                'estimated_delivery' => $selectedRate['etd'],
                'shipping_cost' => $shippingCost,
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'payment_status' => 'pending',
                'order_status' => 'awaiting_payment',
                'notes' => $customerData['notes'] ?? null,
            ]);

            $order->items()->createMany($orderItemsPayload);

            $order->statusLogs()->create([
                'status' => 'awaiting_payment',
                'title_id' => 'Pesanan Dibuat',
                'title_en' => 'Order Created',
                'description_id' => 'Pesanan berhasil dibuat dan menunggu pembayaran.',
                'description_en' => 'Order has been placed and is awaiting payment.',
            ]);

            $cart->items()->delete();
            $cart->update(['voucher_id' => null]);

            return $order;
        });

        $transaction = $this->paymentGateway->createTransaction($order);

        $order->update([
            'snap_token' => $transaction['snap_token'] ?? null,
            'payment_url' => $transaction['payment_url'] ?? null,
        ]);

        $order = $order->fresh(['items', 'statusLogs']);
        $this->notifier->placed($order);

        return $order;
    }

    /**
     * Process an incoming Midtrans/Mock webhook notification after verifying SHA-512 signature.
     *
     * @param  array<string, mixed>  $payload
     *
     * @throws AuthorizationException
     */
    public function handlePaymentWebhook(array $payload): Order
    {
        if (! $this->paymentGateway->verifySignature($payload)) {
            throw new AuthorizationException('Invalid payment signature.');
        }

        $justPaid = false;

        $order = DB::transaction(function () use ($payload, &$justPaid): Order {
            $order = Order::with('items')
                ->where('order_number', (string) ($payload['order_id'] ?? ''))
                ->lockForUpdate()
                ->firstOrFail();

            if (round((float) ($payload['gross_amount'] ?? -1), 2) !== round((float) $order->total_amount, 2)) {
                throw ValidationException::withMessages([
                    'gross_amount' => 'Nominal pembayaran tidak cocok dengan total pesanan.',
                ]);
            }

            $txStatus = (string) ($payload['transaction_status'] ?? '');
            $fraudStatus = (string) ($payload['fraud_status'] ?? 'accept');
            $paymentType = $payload['payment_type'] ?? $order->payment_method;

            if ($txStatus === 'settlement' || ($txStatus === 'capture' && $fraudStatus === 'accept')) {
                if ($order->payment_status === 'paid') {
                    return $order;
                }

                $order->update([
                    'payment_status' => 'paid',
                    'order_status' => 'processing',
                    'payment_method' => $paymentType,
                    'paid_at' => now(),
                ]);

                $order->statusLogs()->create([
                    'status' => 'processing',
                    'title_id' => 'Pembayaran Dikonfirmasi',
                    'title_en' => 'Payment Confirmed',
                    'description_id' => 'Pembayaran telah diterima dan pesanan sedang dikemas.',
                    'description_en' => 'Payment received and your order is being prepared.',
                ]);

                $justPaid = true;

                return $order->fresh(['items', 'statusLogs']);
            }

            if (in_array($txStatus, ['expire', 'cancel', 'deny'], true)) {
                if ($order->order_status === 'cancelled' || $order->payment_status === 'paid') {
                    return $order;
                }

                $this->restoreOrderStock($order);

                $order->update([
                    'payment_status' => $txStatus === 'expire' ? 'expired' : 'failed',
                    'order_status' => 'cancelled',
                    'payment_method' => $paymentType,
                ]);

                $order->statusLogs()->create([
                    'status' => 'cancelled',
                    'title_id' => 'Pesanan Dibatalkan',
                    'title_en' => 'Order Cancelled',
                    'description_id' => 'Pembayaran kedaluwarsa atau dibatalkan; stok lensa dikembalikan.',
                    'description_en' => 'Payment expired or cancelled; lens stock has been restored.',
                ]);
            }

            return $order->fresh(['items', 'statusLogs']);
        });

        // Emails go out only after the payment is committed.
        if ($justPaid) {
            $this->notifier->paid($order);
        }

        return $order;
    }

    /**
     * Mark an order as shipped with a tracking number and append a tracking log.
     */
    public function markAsShipped(Order $order, string $trackingNumber): Order
    {
        $order = DB::transaction(function () use ($order, $trackingNumber): Order {
            $order->update([
                'tracking_number' => trim($trackingNumber),
                'order_status' => 'shipped',
                'shipped_at' => $order->shipped_at ?? now(),
            ]);

            OrderStatusLog::create([
                'order_id' => $order->id,
                'status' => 'shipped',
                'title_id' => 'Dalam Pengiriman',
                'title_en' => 'Shipped',
                'description_id' => "Paket diserahkan ke {$order->courier_service} dengan resi {$order->tracking_number}.",
                'description_en' => "Package handed to {$order->courier_service} with tracking number {$order->tracking_number}.",
            ]);

            return $order->fresh(['statusLogs']);
        });

        $this->notifier->shipped($order);

        return $order;
    }

    /**
     * Mark a shipped order as delivered/completed and append the final tracking log.
     */
    public function markAsCompleted(Order $order): Order
    {
        $wasCompleted = $order->order_status === 'completed';

        $order = DB::transaction(function () use ($order): Order {
            $order->update([
                'order_status' => 'completed',
                'completed_at' => $order->completed_at ?? now(),
            ]);

            OrderStatusLog::create([
                'order_id' => $order->id,
                'status' => 'completed',
                'title_id' => 'Pesanan Selesai',
                'title_en' => 'Order Completed',
                'description_id' => 'Paket telah diterima. Terima kasih telah berbelanja di Soulensis!',
                'description_en' => 'Package delivered. Thank you for shopping with Soulensis!',
            ]);

            return $order->fresh(['statusLogs']);
        });

        if (! $wasCompleted) {
            $this->notifier->completed($order);
        }

        return $order;
    }

    /**
     * Restore reserved variant pieces and voucher quota when an unpaid order is cancelled/expired.
     */
    private function restoreOrderStock(Order $order): void
    {
        $restores = [];
        foreach ($order->items as $item) {
            if ($item->left_variant_id) {
                $restores[$item->left_variant_id] = ($restores[$item->left_variant_id] ?? 0) + $item->quantity;
            }
            if ($item->right_variant_id) {
                $restores[$item->right_variant_id] = ($restores[$item->right_variant_id] ?? 0) + $item->quantity;
            }
        }

        if ($restores !== []) {
            $ids = array_keys($restores);
            sort($ids);
            $variants = ProductVariant::whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            foreach ($restores as $variantId => $qty) {
                $variants->get($variantId)?->increment('stock', $qty);
            }
        }

        if ($order->voucher_id) {
            $voucher = Voucher::whereKey($order->voucher_id)->lockForUpdate()->first();
            if ($voucher && $voucher->used_count > 0) {
                $voucher->decrement('used_count');
            }
        }
    }

    /**
     * @return array{courier_code: string, courier_name: string, service: string, description: string, cost: float, etd: string}
     */
    private function resolveSelectedShippingRate(string $cityCode, string $courierService, ?string $postalCode = null): array
    {
        $rates = $this->shippingCalculator->calculateRates(
            $cityCode,
            (int) config('soulensis.shipping.default_weight_grams', 100),
            $postalCode
        );

        $match = collect($rates)->firstWhere('service', $courierService);

        if (! $match) {
            throw ValidationException::withMessages([
                'courier_service' => 'Layanan kurir yang dipilih tidak tersedia untuk kota tujuan ini.',
            ]);
        }

        return $match;
    }

    private function generateOrderNumber(): string
    {
        do {
            $candidate = 'SLS-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Order::where('order_number', $candidate)->exists());

        return $candidate;
    }
}

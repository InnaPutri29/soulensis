<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Voucher;
use App\Services\Payment\MockPaymentGateway;
use Database\Seeders\SoulensisCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutAndWebhookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SoulensisCatalogSeeder::class);
    }

    public function test_shipping_rates_endpoint_returns_available_couriers(): void
    {
        $this->postJson('/checkout/shipping-rates', [
            'city_code' => 'BDG-KOT',
        ])->assertOk()
            ->assertJsonStructure([
                'rates' => [
                    ['courier_code', 'courier_name', 'service', 'description', 'cost', 'etd'],
                ],
            ]);
    }

    public function test_atomic_checkout_deducts_stock_for_same_and_different_powers_and_creates_order(): void
    {
        $classic = Product::where('slug', 'classic-oval')->firstOrFail();
        $sameVariant = $classic->variants()->where('diopter_label', '-1.50')->firstOrFail(); // stock 20
        $leftOnly = $classic->variants()->where('diopter_label', '-2.00')->firstOrFail();     // stock 20
        $rightOnly = $classic->variants()->where('diopter_label', '-2.50')->firstOrFail();    // stock 20

        // 1 pair same power (-1.50/-1.50 => deducts 2)
        $this->postJson('/cart/items', [
            'product_id' => $classic->id,
            'left_variant_id' => $sameVariant->id,
            'right_variant_id' => $sameVariant->id,
            'quantity' => 1,
        ])->assertOk();

        // 1 pair different power (-2.00/-2.50 => deducts 1 each)
        $this->postJson('/cart/items', [
            'product_id' => $classic->id,
            'left_variant_id' => $leftOnly->id,
            'right_variant_id' => $rightOnly->id,
            'quantity' => 1,
        ])->assertOk();

        $this->postJson('/cart/voucher', ['code' => 'SOULENSIS10'])->assertOk();

        $response = $this->postJson('/checkout', [
            'customer_name' => 'Alya Rahma',
            'customer_phone' => '081234567890',
            'customer_email' => 'alya@example.com',
            'shipping_address' => 'Jl. Senopati No. 10',
            'city_code' => 'JKT-SEL',
            'courier_service' => 'JNE REG',
        ])->assertStatus(201);

        $orderNumber = $response->json('order.order_number');
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        // Subtotal = 2 * 149000 = 298000; 10% discount = 29800; JKT-SEL JNE REG = 10000 => 278200
        $this->assertSame(298000.0, (float) $order->subtotal);
        $this->assertSame(29800.0, (float) $order->discount_amount);
        $this->assertSame(10000.0, (float) $order->shipping_cost);
        $this->assertSame(278200.0, (float) $order->total_amount);
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame('awaiting_payment', $order->order_status);
        $this->assertNotEmpty($order->snap_token);

        $this->assertSame(18, $sameVariant->fresh()->stock);
        $this->assertSame(19, $leftOnly->fresh()->stock);
        $this->assertSame(19, $rightOnly->fresh()->stock);
        $this->assertSame(1, Voucher::where('code', 'SOULENSIS10')->firstOrFail()->used_count);

        // Cart cleared
        $this->getJson('/cart')->assertJsonPath('cart.items_count', 0);
    }

    public function test_checkout_rolls_back_when_stock_becomes_insufficient(): void
    {
        $classic = Product::where('slug', 'classic-oval')->firstOrFail();
        $left = $classic->variants()->where('diopter_label', '-1.75')->firstOrFail();
        $right = $classic->variants()->where('diopter_label', '-2.25')->firstOrFail();

        $this->postJson('/cart/items', [
            'product_id' => $classic->id,
            'left_variant_id' => $left->id,
            'right_variant_id' => $right->id,
            'quantity' => 2,
        ])->assertOk();

        // Simulate concurrent buyer exhausting right variant stock before checkout executes
        $right->update(['stock' => 1]);

        $this->postJson('/checkout', [
            'customer_name' => 'Bima',
            'customer_phone' => '081200001111',
            'customer_email' => 'bima@example.com',
            'shipping_address' => 'Jl. Dago No. 5',
            'city_code' => 'BDG-KOT',
            'courier_service' => 'JNE REG',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['stock']);

        $this->assertDatabaseCount('orders', 0);
        // Left variant must remain untouched (no partial deduction)
        $this->assertSame(20, $left->fresh()->stock);
    }

    public function test_midtrans_webhook_rejects_invalid_signature_and_marks_paid_on_valid_signature(): void
    {
        $classic = Product::where('slug', 'classic-oval')->firstOrFail();
        $left = $classic->variants()->where('diopter_label', '-1.50')->firstOrFail();
        $right = $classic->variants()->where('diopter_label', '-1.50')->firstOrFail();

        $this->postJson('/cart/items', [
            'product_id' => $classic->id,
            'left_variant_id' => $left->id,
            'right_variant_id' => $right->id,
            'quantity' => 1,
        ])->assertOk();

        $orderNumber = $this->postJson('/checkout', [
            'customer_name' => 'Siti Aminah',
            'customer_phone' => '081355556666',
            'customer_email' => 'siti@example.com',
            'shipping_address' => 'Jl. Malioboro 12',
            'city_code' => 'YOG-KOT',
            'courier_service' => 'SiCepat REG',
        ])->assertStatus(201)->json('order.order_number');

        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        $grossAmount = number_format((float) $order->total_amount, 2, '.', '');

        // Invalid signature must return 403
        $this->postJson('/api/webhooks/midtrans', [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => $grossAmount,
            'transaction_status' => 'settlement',
            'signature_key' => 'tampered-invalid-signature',
        ])->assertStatus(403);

        $this->assertSame('pending', $order->fresh()->payment_status);

        // Valid SHA-512 signature transitions order to paid + processing
        $gateway = app(MockPaymentGateway::class);
        $validSignature = $gateway->generateSignature($order, '200');

        $this->postJson('/api/webhooks/midtrans', [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => $grossAmount,
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'payment_type' => 'qris',
            'signature_key' => $validSignature,
        ])->assertOk()
            ->assertJsonPath('payment_status', 'paid')
            ->assertJsonPath('order_status', 'processing');

        // Idempotent repeat webhook does not duplicate status logs
        $logCountBefore = $order->statusLogs()->count();
        $this->postJson('/api/webhooks/midtrans', [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => $grossAmount,
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'payment_type' => 'qris',
            'signature_key' => $validSignature,
        ])->assertOk();

        $this->assertSame($logCountBefore, $order->statusLogs()->count());
    }

    public function test_mock_payment_expire_restores_variant_stock_and_voucher_usage(): void
    {
        $classic = Product::where('slug', 'classic-oval')->firstOrFail();
        $variant = $classic->variants()->where('diopter_label', '-3.00')->firstOrFail();

        $this->postJson('/cart/items', [
            'product_id' => $classic->id,
            'left_variant_id' => $variant->id,
            'right_variant_id' => $variant->id,
            'quantity' => 1,
        ])->assertOk();

        $this->postJson('/cart/voucher', ['code' => 'SOULENSIS10'])->assertOk();

        $orderNumber = $this->postJson('/checkout', [
            'customer_name' => 'Dedi',
            'customer_phone' => '081999990000',
            'customer_email' => 'dedi@example.com',
            'shipping_address' => 'Jl. Sudirman 88',
            'city_code' => 'JKT-PUS',
            'courier_service' => 'J&T EZ',
        ])->assertStatus(201)->json('order.order_number');

        $this->assertSame(18, $variant->fresh()->stock);
        $this->assertSame(1, Voucher::where('code', 'SOULENSIS10')->firstOrFail()->used_count);

        $this->postJson("/checkout/mock-pay/{$orderNumber}", [
            'action' => 'expire',
        ])->assertOk()
            ->assertJsonPath('order.payment_status', 'expired')
            ->assertJsonPath('order.order_status', 'cancelled');

        $this->assertSame(20, $variant->fresh()->stock);
        $this->assertSame(0, Voucher::where('code', 'SOULENSIS10')->firstOrFail()->used_count);
    }
}

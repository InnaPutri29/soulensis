<?php

namespace Tests\Feature;

use App\Mail\OrderMail;
use App\Models\Order;
use App\Models\Product;
use App\Services\CheckoutService;
use Database\Seeders\SoulensisCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderEmailsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SoulensisCatalogSeeder::class);
    }

    private function checkout(): string
    {
        $classic = Product::where('slug', 'classic-oval')->firstOrFail();
        $variant = $classic->variants()->where('diopter_label', '-1.50')->firstOrFail();

        $this->postJson('/cart/items', [
            'product_id' => $classic->id,
            'left_variant_id' => $variant->id,
            'right_variant_id' => $variant->id,
        ])->assertOk();

        return $this->postJson('/checkout', [
            'customer_name' => 'Alya Rahma',
            'customer_phone' => '081234567890',
            'customer_email' => 'alya@example.com',
            'shipping_address' => 'Jl. Senopati No. 10',
            'city_code' => 'JKT-SEL',
            'courier_service' => 'JNE REG',
        ])->assertCreated()->json('order.order_number');
    }

    public function test_buyer_and_admin_get_emails_through_the_order_lifecycle(): void
    {
        Mail::fake();
        config(['soulensis.admin.notify_email' => 'owner@example.com']);

        $number = $this->checkout();
        Mail::assertSent(OrderMail::class, fn (OrderMail $m) => $m->type === 'placed' && $m->hasTo('alya@example.com'));

        $this->postJson("/checkout/mock-pay/{$number}", ['action' => 'pay'])->assertOk();
        // Webhook retries must not send duplicates.
        $this->postJson("/checkout/mock-pay/{$number}", ['action' => 'pay']);
        Mail::assertSent(OrderMail::class, fn (OrderMail $m) => $m->type === 'paid' && $m->hasTo('alya@example.com'));
        Mail::assertSent(OrderMail::class, fn (OrderMail $m) => $m->type === 'admin_paid' && $m->hasTo('owner@example.com'));

        $order = Order::where('order_number', $number)->firstOrFail();
        app(CheckoutService::class)->markAsShipped($order, 'JNE123456');
        Mail::assertSent(OrderMail::class, fn (OrderMail $m) => $m->type === 'shipped' && $m->order->tracking_number === 'JNE123456');

        app(CheckoutService::class)->markAsCompleted($order->refresh());
        app(CheckoutService::class)->markAsCompleted($order->refresh());
        Mail::assertSent(OrderMail::class, fn (OrderMail $m) => $m->type === 'completed');

        $sent = collect(Mail::sent(OrderMail::class))->countBy(fn (OrderMail $m) => $m->type)->all();
        $this->assertSame(['placed' => 1, 'paid' => 1, 'admin_paid' => 1, 'shipped' => 1, 'completed' => 1], $sent);
    }

    public function test_emails_render_in_the_buyer_language(): void
    {
        $this->post('/locale', ['locale' => 'en']);
        Mail::fake();
        $number = $this->checkout();

        $order = Order::where('order_number', $number)->firstOrFail();
        $this->assertSame('en', $order->locale);

        app()->setLocale('en');
        $html = (new OrderMail($order, 'placed'))->render();
        $this->assertStringContainsString('Pay Now', $html);
        $this->assertStringContainsString($number, $html);

        app()->setLocale('id');
        $html = (new OrderMail($order->refresh(), 'shipped'))->render();
        $this->assertStringContainsString('Lacak Pesanan', $html);
    }
}

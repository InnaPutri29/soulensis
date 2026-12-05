<?php

namespace Tests\Feature;

use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\RelationManagers\VariantsRelationManager;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\SoulensisCatalogSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SoulensisCatalogSeeder::class);
        $this->actingAs(User::where('email', 'admin@soulensis.id')->firstOrFail());
    }

    private function placePaidOrder(): Order
    {
        $classic = Product::where('slug', 'classic-oval')->firstOrFail();
        $variant = $classic->variants()->where('diopter_label', '-1.50')->firstOrFail();

        $this->postJson('/cart/items', [
            'product_id' => $classic->id,
            'left_variant_id' => $variant->id,
            'right_variant_id' => $variant->id,
        ])->assertOk();

        $orderNumber = $this->postJson('/checkout', [
            'customer_name' => 'Alya Rahma',
            'customer_phone' => '081234567890',
            'customer_email' => 'alya@example.com',
            'shipping_address' => 'Jl. Senopati No. 10',
            'city_code' => 'JKT-SEL',
            'courier_service' => 'JNE REG',
        ])->assertCreated()->json('order.order_number');

        $this->postJson("/checkout/mock-pay/{$orderNumber}", ['action' => 'pay'])->assertOk();

        return Order::where('order_number', $orderNumber)->firstOrFail();
    }

    public function test_admin_can_ship_with_resi_and_complete_order_visible_on_tracking(): void
    {
        $order = $this->placePaidOrder();

        Livewire::test(ListOrders::class)
            ->assertCanSeeTableRecords([$order])
            ->callAction(TestAction::make('ship')->table($order), data: ['tracking_number' => 'JNE0012345678'])
            ->assertHasNoFormErrors();

        $order->refresh();
        $this->assertSame('shipped', $order->order_status);
        $this->assertSame('JNE0012345678', $order->tracking_number);

        Livewire::test(ViewOrder::class, ['record' => $order->getRouteKey()])
            ->callAction('complete');

        $this->assertSame('completed', $order->refresh()->order_status);
        $this->assertSame(
            ['completed', 'shipped', 'processing', 'awaiting_payment'],
            $order->statusLogs()->pluck('status')->all()
        );

        $this->get("/track-order?order_number={$order->order_number}&contact=alya@example.com")
            ->assertOk()
            ->assertSee('JNE0012345678');
    }

    public function test_ship_action_hidden_until_order_is_paid(): void
    {
        $order = $this->placePaidOrder();
        $order->update(['payment_status' => 'pending', 'order_status' => 'awaiting_payment']);

        Livewire::test(ListOrders::class)
            ->assertActionHidden(TestAction::make('ship')->table($order));
    }

    public function test_paid_filter_and_variant_stock_manager_render(): void
    {
        $this->placePaidOrder();
        $product = Product::where('slug', 'half-moon-reading')->firstOrFail();

        Livewire::test(ListOrders::class)
            ->filterTable('payment_status', 'paid')
            ->assertCountTableRecords(1);

        Livewire::test(VariantsRelationManager::class, [
            'ownerRecord' => $product,
            'pageClass' => EditProduct::class,
        ])->assertCountTableRecords(15);

        $this->get('/admin/orders/'.Order::first()->getRouteKey())->assertOk();
    }
}

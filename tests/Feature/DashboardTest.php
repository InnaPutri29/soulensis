<?php

namespace Tests\Feature;

use App\Filament\Widgets\OrdersToShip;
use App\Filament\Widgets\RevenueChart;
use App\Filament\Widgets\StoreStatsOverview;
use App\Filament\Widgets\TopDioptersChart;
use App\Filament\Widgets\TopProducts;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\SalesStats;
use Database\Seeders\SoulensisCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SoulensisCatalogSeeder::class);
        Mail::fake();
    }

    private function paidOrder(string $left, string $right): Order
    {
        $classic = Product::where('slug', 'classic-oval')->firstOrFail();

        $this->postJson('/cart/items', [
            'product_id' => $classic->id,
            'left_variant_id' => $classic->variants()->where('diopter_label', $left)->value('id'),
            'right_variant_id' => $classic->variants()->where('diopter_label', $right)->value('id'),
        ])->assertOk();

        $number = $this->postJson('/checkout', [
            'customer_name' => 'Alya Rahma',
            'customer_phone' => '081234567890',
            'customer_email' => 'alya@example.com',
            'shipping_address' => 'Jl. Senopati No. 10',
            'city_code' => 'JKT-SEL',
            'courier_service' => 'JNE REG',
        ])->assertCreated()->json('order.order_number');

        $this->postJson("/checkout/mock-pay/{$number}", ['action' => 'pay'])->assertOk();

        return Order::where('order_number', $number)->firstOrFail();
    }

    public function test_dashboard_shows_sales_orders_to_ship_and_best_sellers(): void
    {
        $first = $this->paidOrder('-1.50', '-1.50');
        $this->paidOrder('-1.50', '-2.00');

        $daily = SalesStats::dailyRevenue(7);
        $this->assertCount(7, $daily);
        $this->assertEqualsWithDelta((float) Order::sum('total_amount'), end($daily), 0.01);
        $this->assertSame(['-1.50' => 3, '-2.00' => 1], SalesStats::piecesPerDiopter(30));

        $this->actingAs(User::where('email', 'admin@soulensis.id')->firstOrFail());
        $this->get('/admin')->assertOk();

        Livewire::test(StoreStatsOverview::class)->assertSee('Omzet Hari Ini')->assertSee(SalesStats::rupiah((float) Order::sum('total_amount')));
        Livewire::test(RevenueChart::class)->assertOk();
        Livewire::test(TopDioptersChart::class)->assertOk();
        Livewire::test(OrdersToShip::class)->assertCanSeeTableRecords([$first]);
        Livewire::test(TopProducts::class)->assertSee('Classic Oval')->assertSee('2 pasang');
    }
}

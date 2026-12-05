<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Models\Voucher;
use Database\Seeders\SoulensisCatalogSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Fase1SetupTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_root_and_filament_login_load(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/admin/login')->assertStatus(200);
    }

    public function test_catalog_seeder_creates_three_products_variants_vouchers_and_admin(): void
    {
        $this->seed(SoulensisCatalogSeeder::class);

        $this->assertDatabaseCount('products', 3);
        $this->assertSame(16, Product::where('slug', 'classic-oval')->firstOrFail()->variants()->count());
        $this->assertSame(16, Product::where('slug', 'extended-size')->firstOrFail()->variants()->count());
        $this->assertSame(15, Product::where('slug', 'half-moon-reading')->firstOrFail()->variants()->count());

        $voucher = Voucher::where('code', 'SOULENSIS10')->firstOrFail();
        $this->assertSame(14900.0, $voucher->calculateDiscount(149000));
        $this->assertSame(0.0, $voucher->calculateDiscount(50000));

        $admin = User::where('email', 'admin@soulensis.id')->firstOrFail();
        $this->assertTrue($admin->canAccessPanel(Filament::getDefaultPanel()));

        $customer = User::factory()->create(['is_admin' => false]);
        $this->assertFalse($customer->canAccessPanel(Filament::getDefaultPanel()));
    }
}

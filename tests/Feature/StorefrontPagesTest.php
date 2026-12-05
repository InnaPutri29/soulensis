<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\SoulensisCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class StorefrontPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SoulensisCatalogSeeder::class);
    }

    public function test_home_renders_products_reviews_and_translations(): void
    {
        $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->has('products', 3)
            ->has('reviews')
            ->where('translations', fn ($translations) => $translations['nav.track'] === 'Lacak Pesanan'));
    }

    public function test_product_detail_lists_active_diopter_variants(): void
    {
        $this->get('/products/half-moon-reading')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Products/Show')
            ->has('product.variants', 15)
            ->where('product.variants.0.diopter_label', '+1.00'));

        $this->get('/products/does-not-exist')->assertNotFound();
    }

    public function test_all_products_page_lists_catalog_with_diopter_ranges(): void
    {
        $this->get('/products')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Products/Index')
            ->has('products', 3)
            ->where('products.0.diopter_min', '-1.00')
            ->where('products.0.diopter_max', '-6.00')
            ->where('products.2.diopter_max', '+6.00'));
    }

    public function test_checkout_and_track_order_pages_render(): void
    {
        $this->get('/checkout')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Checkout/Index')
            ->has('destinations'));

        $this->get('/track-order?order_number=SL-NOPE&contact=x@example.com')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('TrackOrder/Index')
                ->where('notFound', true)
                ->where('order', null));
    }

    public function test_admin_resources_and_dashboard_load_for_admin(): void
    {
        $admin = User::where('email', 'admin@soulensis.id')->firstOrFail();
        $product = Product::firstOrFail();

        $this->actingAs($admin);
        $this->get('/admin')->assertOk();
        $this->get('/admin/products')->assertOk();
        $this->get("/admin/products/{$product->id}/edit")->assertOk();
        $this->get('/admin/orders')->assertOk();
        $this->get('/admin/vouchers')->assertOk();
    }
}

<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductVariant;
use Database\Seeders\SoulensisCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SoulensisCatalogSeeder::class);
    }

    public function test_can_add_different_left_and_right_diopters_to_persistent_cart(): void
    {
        $product = Product::where('slug', 'classic-oval')->firstOrFail();
        $left = $product->variants()->where('diopter_label', '-1.50')->firstOrFail();
        $right = $product->variants()->where('diopter_label', '-2.00')->firstOrFail();

        $this->postJson('/cart/items', [
            'product_id' => $product->id,
            'left_variant_id' => $left->id,
            'right_variant_id' => $right->id,
            'quantity' => 1,
        ])->assertOk()
            ->assertJsonPath('cart.items_count', 1)
            ->assertJsonPath('cart.items.0.left_diopter_label', '-1.50')
            ->assertJsonPath('cart.items.0.right_diopter_label', '-2.00')
            ->assertJsonPath('cart.items.0.same_power', false);

        $this->getJson('/cart')
            ->assertOk()
            ->assertJsonPath('cart.items_count', 1)
            ->assertJsonPath('cart.subtotal', 149000);
    }

    public function test_same_power_pair_requires_at_least_two_pieces_in_stock(): void
    {
        $product = Product::where('slug', 'classic-oval')->firstOrFail();
        $variant = $product->variants()->where('diopter_label', '-1.00')->firstOrFail();
        $variant->update(['stock' => 1]);

        $this->postJson('/cart/items', [
            'product_id' => $product->id,
            'left_variant_id' => $variant->id,
            'right_variant_id' => $variant->id,
            'quantity' => 1,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['stock']);

        $variant->update(['stock' => 2]);

        $this->postJson('/cart/items', [
            'product_id' => $product->id,
            'left_variant_id' => $variant->id,
            'right_variant_id' => $variant->id,
            'quantity' => 1,
        ])->assertOk()
            ->assertJsonPath('cart.items.0.same_power', true);
    }

    public function test_cross_item_cart_demand_cannot_exceed_variant_stock(): void
    {
        $product = Product::where('slug', 'classic-oval')->firstOrFail();
        $sharedLeft = $product->variants()->where('diopter_label', '-1.25')->firstOrFail();
        $rightA = $product->variants()->where('diopter_label', '-2.00')->firstOrFail();
        $rightB = $product->variants()->where('diopter_label', '-2.50')->firstOrFail();

        $sharedLeft->update(['stock' => 2]);

        $this->postJson('/cart/items', [
            'product_id' => $product->id,
            'left_variant_id' => $sharedLeft->id,
            'right_variant_id' => $rightA->id,
            'quantity' => 1,
        ])->assertOk();

        $this->postJson('/cart/items', [
            'product_id' => $product->id,
            'left_variant_id' => $sharedLeft->id,
            'right_variant_id' => $rightB->id,
            'quantity' => 2,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['stock']);
    }

    public function test_voucher_applies_and_validates_minimum_subtotal(): void
    {
        $product = Product::where('slug', 'half-moon-reading')->firstOrFail();
        $left = $product->variants()->where('diopter_label', '+1.50')->firstOrFail();
        $right = $product->variants()->where('diopter_label', '+2.00')->firstOrFail();

        $this->postJson('/cart/items', [
            'product_id' => $product->id,
            'left_variant_id' => $left->id,
            'right_variant_id' => $right->id,
            'quantity' => 1,
        ])->assertOk();

        // HEMAT20K requires min_order_amount 180000, while Half-Moon is 139000
        $this->postJson('/cart/voucher', ['code' => 'HEMAT20K'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['code']);

        // SOULENSIS10 requires min_order_amount 100000 (10% of 139000 = 13900)
        $this->postJson('/cart/voucher', ['code' => 'soulensis10'])
            ->assertOk()
            ->assertJsonPath('cart.voucher.code', 'SOULENSIS10')
            ->assertJsonPath('cart.discount_amount', 13900)
            ->assertJsonPath('cart.total_after_discount', 125100);
    }

    public function test_locale_can_be_switched_between_id_and_en(): void
    {
        $this->post('/locale', ['locale' => 'en'])->assertRedirect();
        $this->assertSame('en', session('locale'));

        $this->post('/locale', ['locale' => 'id'])->assertRedirect();
        $this->assertSame('id', session('locale'));
    }
}

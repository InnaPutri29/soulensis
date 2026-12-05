<?php

namespace Tests\Feature;

use App\Filament\Resources\Reviews\Pages\CreateReview;
use App\Filament\Resources\Reviews\Pages\ListReviews;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Services\CheckoutService;
use Database\Seeders\SoulensisCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Livewire\Livewire;
use Tests\TestCase;

class ReviewsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SoulensisCatalogSeeder::class);
    }

    private function placeOrder(bool $complete = true): Order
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
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        if ($complete) {
            app(CheckoutService::class)->markAsShipped($order, 'JNE001');
            app(CheckoutService::class)->markAsCompleted($order->refresh());
        }

        return $order->refresh();
    }

    private function reviewPayload(Order $order, array $overrides = []): array
    {
        return array_merge([
            'order_number' => $order->order_number,
            'contact' => 'alya@example.com',
            'product_id' => $order->items->first()->product_id,
            'rating' => 4,
            'eyewear_type' => 'sunglasses',
            'reviewer_name' => '',
            'comment' => 'Nempel kuat di sunglasses dan jelas untuk baca HP.',
        ], $overrides);
    }

    public function test_buyer_of_completed_order_can_submit_review_that_waits_for_approval(): void
    {
        $order = $this->placeOrder();

        $this->get("/track-order?order_number={$order->order_number}&contact=alya@example.com")
            ->assertInertia(fn (Assert $page) => $page
                ->where('reviewItems.0.product_id', $order->items->first()->product_id)
                ->where('reviewItems.0.reviewed', false));

        $this->post('/track-order/reviews', $this->reviewPayload($order))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $review = Review::where('order_id', $order->id)->firstOrFail();
        $this->assertTrue($review->is_verified);
        $this->assertFalse($review->is_published);
        $this->assertSame('Alya Rahma', $review->reviewer_name);
        $this->assertSame(4, $review->rating);

        // Not visible on the product page until approved.
        $this->get('/products/classic-oval')->assertInertia(fn (Assert $page) => $page
            ->where('reviews', fn ($reviews) => collect($reviews)->doesntContain('id', $review->id)));

        $review->update(['is_published' => true]);

        $this->get('/products/classic-oval')->assertInertia(fn (Assert $page) => $page
            ->where('reviews', fn ($reviews) => collect($reviews)->contains('id', $review->id))
            ->where('reviewSummary.count', fn ($count) => $count >= 1));
    }

    public function test_review_rejected_for_unfinished_order_wrong_contact_or_duplicate(): void
    {
        $unfinished = $this->placeOrder(complete: false);
        $this->post('/track-order/reviews', $this->reviewPayload($unfinished))->assertSessionHasErrors('comment');

        $order = $this->placeOrder();
        $this->post('/track-order/reviews', $this->reviewPayload($order, ['contact' => 'someone@else.com']))
            ->assertSessionHasErrors('comment');

        $this->post('/track-order/reviews', $this->reviewPayload($order))->assertSessionHasNoErrors();
        $this->post('/track-order/reviews', $this->reviewPayload($order))->assertSessionHasErrors('comment');

        $this->assertSame(1, Review::whereNotNull('order_id')->count());
    }

    public function test_admin_can_list_create_and_bulk_publish_reviews(): void
    {
        $this->actingAs(User::where('email', 'admin@soulensis.id')->firstOrFail());
        $product = Product::where('slug', 'extended-size')->firstOrFail();

        Livewire::test(CreateReview::class)
            ->fillForm([
                'product_id' => $product->id,
                'reviewer_name' => 'Sari',
                'rating' => 5,
                'eyewear_type' => 'goggles',
                'comment_id' => 'Testimoni dari WhatsApp, mantap.',
                'is_published' => false,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $review = Review::where('reviewer_name', 'Sari')->firstOrFail();

        Livewire::test(ListReviews::class)
            ->assertCanSeeTableRecords([$review])
            ->callTableBulkAction('publish', [$review]);

        $this->assertTrue($review->refresh()->is_published);
        $this->get('/admin/reviews')->assertOk();
    }
}

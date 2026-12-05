<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Manages persistent guest/authenticated shopping carts, per-piece OS/OD stock
 * validation, and promotional voucher calculations.
 */
class CartService
{
    public const COOKIE_NAME = 'soulensis_cart_token';

    /**
     * Look up an existing cart without creating an empty database row.
     */
    public function findExistingCart(?Request $request = null): ?Cart
    {
        $request ??= request();

        $token = $request->session()->get(self::COOKIE_NAME)
            ?: $request->cookie(self::COOKIE_NAME);

        if (! is_string($token) || $token === '') {
            return null;
        }

        return Cart::where('session_token', $token)->first();
    }

    /**
     * Summarize the cart for a request without eagerly creating a cart row for visitors.
     *
     * @return array<string, mixed>
     */
    public function summarizeForRequest(Request $request, string $locale = 'id'): array
    {
        $cart = $this->findExistingCart($request);

        return $cart ? $this->summarize($cart, $locale) : $this->emptySummary();
    }

    /**
     * @return array<string, mixed>
     */
    public function emptySummary(): array
    {
        return [
            'id' => null,
            'items' => [],
            'items_count' => 0,
            'subtotal' => 0.0,
            'discount_amount' => 0.0,
            'total_after_discount' => 0.0,
            'voucher' => null,
        ];
    }

    /**
     * Resolve the current cart using session/cookie token, creating one if absent.
     */
    public function resolveCart(?Request $request = null): Cart
    {
        $request ??= request();

        $token = $request->session()->get(self::COOKIE_NAME)
            ?: $request->cookie(self::COOKIE_NAME);

        if (! is_string($token) || $token === '') {
            $token = (string) Str::uuid();
        }

        $request->session()->put(self::COOKIE_NAME, $token);
        Cookie::queue(self::COOKIE_NAME, $token, 60 * 24 * 30);

        return Cart::firstOrCreate(
            ['session_token' => $token],
            ['user_id' => $request->user()?->id]
        );
    }

    /**
     * Add a left/right diopter pair to the cart while enforcing per-piece stock.
     */
    public function addItem(
        Cart $cart,
        int $productId,
        int $leftVariantId,
        int $rightVariantId,
        int $quantity = 1
    ): CartItem {
        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah minimal adalah 1 pasang.',
            ]);
        }

        $product = Product::whereKey($productId)->where('is_active', true)->first();
        if (! $product) {
            throw ValidationException::withMessages([
                'product_id' => 'Produk tidak tersedia.',
            ]);
        }

        $left = ProductVariant::whereKey($leftVariantId)
            ->where('product_id', $product->id)
            ->where('is_active', true)
            ->first();

        $right = ProductVariant::whereKey($rightVariantId)
            ->where('product_id', $product->id)
            ->where('is_active', true)
            ->first();

        if (! $left || ! $right) {
            throw ValidationException::withMessages([
                'variant' => 'Varian dioptri kiri dan kanan wajib dipilih dari produk yang sama.',
            ]);
        }

        $existing = $cart->items()
            ->where('product_id', $product->id)
            ->where('left_variant_id', $left->id)
            ->where('right_variant_id', $right->id)
            ->first();

        $targetQuantity = ($existing?->quantity ?? 0) + $quantity;

        $this->assertCartDemandWithinStock($cart, $left, $right, $targetQuantity, $existing?->id);

        if ($existing) {
            $existing->update(['quantity' => $targetQuantity]);

            return $existing->fresh();
        }

        return $cart->items()->create([
            'product_id' => $product->id,
            'left_variant_id' => $left->id,
            'right_variant_id' => $right->id,
            'same_power' => $left->id === $right->id,
            'quantity' => $quantity,
        ]);
    }

    /**
     * Update quantity of an existing cart item (or delete if quantity <= 0).
     */
    public function updateItemQuantity(Cart $cart, int $itemId, int $quantity): void
    {
        $item = $cart->items()->whereKey($itemId)->firstOrFail();

        if ($quantity <= 0) {
            $item->delete();

            return;
        }

        $left = ProductVariant::whereKey($item->left_variant_id)->where('is_active', true)->first();
        $right = ProductVariant::whereKey($item->right_variant_id)->where('is_active', true)->first();

        if (! $left || ! $right) {
            throw ValidationException::withMessages([
                'variant' => 'Varian dioptri sudah tidak aktif.',
            ]);
        }

        $this->assertCartDemandWithinStock($cart, $left, $right, $quantity, $item->id);

        $item->update(['quantity' => $quantity]);
    }

    /**
     * Remove an item from the cart.
     */
    public function removeItem(Cart $cart, int $itemId): void
    {
        $cart->items()->whereKey($itemId)->delete();
    }

    /**
     * Validate and attach a promotional voucher code to the cart.
     */
    public function applyVoucher(Cart $cart, string $code): Voucher
    {
        $normalized = strtoupper(trim($code));
        $voucher = Voucher::where('code', $normalized)->first();

        if (! $voucher) {
            throw ValidationException::withMessages([
                'code' => 'Kode voucher tidak ditemukan.',
            ]);
        }

        $summary = $this->summarize($cart);

        if (! $voucher->isCurrentlyValid($summary['subtotal'])) {
            $minOrder = number_format((float) $voucher->min_order_amount, 0, ',', '.');

            throw ValidationException::withMessages([
                'code' => "Voucher tidak berlaku atau belum memenuhi minimum belanja Rp{$minOrder}.",
            ]);
        }

        $cart->update(['voucher_id' => $voucher->id]);

        return $voucher;
    }

    /**
     * Detach any promotional voucher from the cart.
     */
    public function removeVoucher(Cart $cart): void
    {
        $cart->update(['voucher_id' => null]);
    }

    /**
     * Compute unit price for one pair (OS + OD) based on product base price and variant adjustments.
     */
    public function pairUnitPrice(Product $product, ProductVariant $left, ProductVariant $right): float
    {
        return max(
            0.0,
            (float) $product->base_price + (float) $left->price_adjustment + (float) $right->price_adjustment
        );
    }

    /**
     * Build a structured, server-verified cart summary payload.
     *
     * @return array<string, mixed>
     */
    public function summarize(Cart $cart, string $locale = 'id'): array
    {
        $cart->loadMissing([
            'voucher',
            'items.product',
            'items.leftVariant',
            'items.rightVariant',
        ]);

        $items = [];
        $subtotal = 0.0;
        $itemsCount = 0;

        foreach ($cart->items as $item) {
            $product = $item->product;
            $left = $item->leftVariant;
            $right = $item->rightVariant;

            if (! $product || ! $left || ! $right) {
                continue;
            }

            $unitPrice = $this->pairUnitPrice($product, $left, $right);
            $lineTotal = round($unitPrice * $item->quantity, 2);
            $subtotal += $lineTotal;
            $itemsCount += $item->quantity;

            $items[] = [
                'id' => $item->id,
                'product_id' => $product->id,
                'slug' => $product->slug,
                'product_name' => $product->localized('name', $locale),
                'image' => $product->imageUrls()[0] ?? '/images/logo.jpeg',
                'left_variant_id' => $left->id,
                'right_variant_id' => $right->id,
                'left_diopter_label' => $left->diopter_label,
                'right_diopter_label' => $right->diopter_label,
                'same_power' => (bool) $item->same_power,
                'quantity' => (int) $item->quantity,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
            ];
        }

        $subtotal = round($subtotal, 2);
        $voucher = $cart->voucher;
        $discountAmount = $voucher ? $voucher->calculateDiscount($subtotal) : 0.0;

        return [
            'id' => $cart->id,
            'items' => $items,
            'items_count' => $itemsCount,
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'total_after_discount' => max(0.0, round($subtotal - $discountAmount, 2)),
            'voucher' => $voucher ? [
                'code' => $voucher->code,
                'name' => $locale === 'en' ? $voucher->name_en : $voucher->name_id,
                'type' => $voucher->type,
                'value' => (float) $voucher->value,
                'valid_for_subtotal' => $voucher->isCurrentlyValid($subtotal),
            ] : null,
        ];
    }

    /**
     * Verify total per-piece demand across the entire cart does not exceed variant stock.
     */
    private function assertCartDemandWithinStock(
        Cart $cart,
        ProductVariant $left,
        ProductVariant $right,
        int $targetQuantity,
        ?int $excludeItemId = null
    ): void {
        $demand = [];

        foreach ($cart->items()->get() as $otherItem) {
            if ($excludeItemId !== null && $otherItem->id === $excludeItemId) {
                continue;
            }

            $demand[$otherItem->left_variant_id] = ($demand[$otherItem->left_variant_id] ?? 0) + $otherItem->quantity;
            $demand[$otherItem->right_variant_id] = ($demand[$otherItem->right_variant_id] ?? 0) + $otherItem->quantity;
        }

        $demand[$left->id] = ($demand[$left->id] ?? 0) + $targetQuantity;
        $demand[$right->id] = ($demand[$right->id] ?? 0) + $targetQuantity;

        foreach ([$left, $right] as $variant) {
            $needed = $demand[$variant->id] ?? 0;

            if ($variant->stock < $needed) {
                throw ValidationException::withMessages([
                    'stock' => "Stok dioptri {$variant->diopter_label} tidak mencukupi (tersedia {$variant->stock} keping, dibutuhkan {$needed} keping).",
                ]);
            }
        }
    }
}

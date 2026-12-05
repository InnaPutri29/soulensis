<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Handles persistent storefront cart mutations and promotional voucher application.
 */
class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService) {}

    public function show(Request $request): JsonResponse
    {
        return response()->json([
            'cart' => $this->cartService->summarizeForRequest($request, app()->getLocale()),
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'left_variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'right_variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $cart = $this->cartService->resolveCart($request);

        $this->cartService->addItem(
            $cart,
            (int) $validated['product_id'],
            (int) $validated['left_variant_id'],
            (int) $validated['right_variant_id'],
            (int) ($validated['quantity'] ?? 1)
        );

        return $this->respondWithCart($request, $cart);
    }

    public function update(Request $request, int $itemId): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        $cart = $this->cartService->resolveCart($request);
        $this->cartService->updateItemQuantity($cart, $itemId, (int) $validated['quantity']);

        return $this->respondWithCart($request, $cart);
    }

    public function destroy(Request $request, int $itemId): RedirectResponse|JsonResponse
    {
        $cart = $this->cartService->resolveCart($request);
        $this->cartService->removeItem($cart, $itemId);

        return $this->respondWithCart($request, $cart);
    }

    public function applyVoucher(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        $cart = $this->cartService->resolveCart($request);
        $this->cartService->applyVoucher($cart, $validated['code']);

        return $this->respondWithCart($request, $cart);
    }

    public function removeVoucher(Request $request): RedirectResponse|JsonResponse
    {
        $cart = $this->cartService->resolveCart($request);
        $this->cartService->removeVoucher($cart);

        return $this->respondWithCart($request, $cart);
    }

    private function respondWithCart(Request $request, \App\Models\Cart $cart): RedirectResponse|JsonResponse
    {
        if ($request->wantsJson() && ! $request->header('X-Inertia')) {
            return response()->json([
                'cart' => $this->cartService->summarize($cart->fresh(), app()->getLocale()),
            ]);
        }

        return back();
    }
}

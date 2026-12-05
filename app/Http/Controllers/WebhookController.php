<?php

namespace App\Http\Controllers;

use App\Services\CheckoutService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Receives automated payment notifications from Midtrans Snap / Mock gateway.
 */
class WebhookController extends Controller
{
    public function __construct(private readonly CheckoutService $checkoutService) {}

    public function midtrans(Request $request): JsonResponse
    {
        try {
            $order = $this->checkoutService->handlePaymentWebhook($request->all());
        } catch (AuthorizationException) {
            return response()->json(['message' => 'Invalid signature.'], 403);
        }

        return response()->json([
            'message' => 'OK',
            'order_number' => $order->order_number,
            'payment_status' => $order->payment_status,
            'order_status' => $order->order_status,
        ]);
    }
}

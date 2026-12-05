<?php

namespace App\Http\Controllers;

use App\Contracts\ShippingCalculatorInterface;
use App\Models\Order;
use App\Services\CartService;
use App\Services\CheckoutService;
use App\Services\Payment\MockPaymentGateway;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Handles shipping rate lookup, atomic order placement, and local mock payment simulation.
 */
class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CheckoutService $checkoutService,
        private readonly ShippingCalculatorInterface $shippingCalculator,
    ) {}

    public function index(): Response
    {
        return Inertia::render('Checkout/Index', [
            'destinations' => $this->shippingCalculator->destinations(),
            'paymentDriver' => config('soulensis.payment.driver'),
            'midtransClientKey' => config('soulensis.payment.midtrans.client_key'),
        ]);
    }

    public function shippingRates(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'city_code' => ['required', 'string', 'max:32'],
            'postal_code' => ['nullable', 'string', 'max:10'],
        ]);

        $rates = $this->shippingCalculator->calculateRates(
            $validated['city_code'],
            (int) config('soulensis.shipping.default_weight_grams', 100),
            $validated['postal_code'] ?? null
        );

        return response()->json(['rates' => $rates]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_email' => ['required', 'email', 'max:120'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'city_code' => ['required', 'string', 'max:32'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'courier_service' => ['required', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $cart = $this->cartService->resolveCart($request);
        $order = $this->checkoutService->placeOrder($cart, $validated);

        if ($request->wantsJson() && ! $request->header('X-Inertia')) {
            return response()->json(['order' => $order], 201);
        }

        return redirect()->route('checkout.mock-pay.show', ['order' => $order->order_number]);
    }

    public function showMockPayment(Request $request, Order $order): Response|JsonResponse
    {
        $order->load(['items', 'statusLogs']);

        if ($request->wantsJson() && ! $request->header('X-Inertia')) {
            return response()->json([
                'order' => $order,
                'driver' => config('soulensis.payment.driver'),
            ]);
        }

        return Inertia::render('Checkout/Payment', [
            'order' => $order->only([
                'order_number', 'customer_name', 'total_amount', 'payment_status', 'order_status',
            ]),
            'driver' => config('soulensis.payment.driver'),
            'snapToken' => $order->snap_token,
            'midtransClientKey' => config('soulensis.payment.midtrans.client_key'),
            'midtransIsProduction' => (bool) config('soulensis.payment.midtrans.is_production'),
        ]);
    }

    public function processMockPayment(Request $request, Order $order, MockPaymentGateway $mockGateway): RedirectResponse|JsonResponse
    {
        if (config('soulensis.payment.driver') !== 'mock' && ! app()->environment('testing')) {
            abort(404);
        }

        $validated = $request->validate([
            'action' => ['required', 'in:pay,expire,cancel'],
            'payment_type' => ['nullable', 'string', 'max:40'],
        ]);

        $statusMap = [
            'pay' => ['code' => '200', 'tx' => 'settlement'],
            'expire' => ['code' => '202', 'tx' => 'expire'],
            'cancel' => ['code' => '202', 'tx' => 'cancel'],
        ];

        $choice = $statusMap[$validated['action']];
        $grossAmount = number_format((float) $order->total_amount, 2, '.', '');

        $updated = $this->checkoutService->handlePaymentWebhook([
            'order_id' => $order->order_number,
            'status_code' => $choice['code'],
            'gross_amount' => $grossAmount,
            'transaction_status' => $choice['tx'],
            'fraud_status' => 'accept',
            'payment_type' => $validated['payment_type'] ?? 'qris',
            'signature_key' => $mockGateway->generateSignature($order, $choice['code']),
        ]);

        if ($request->wantsJson() && ! $request->header('X-Inertia')) {
            return response()->json(['order' => $updated]);
        }

        return back();
    }
}

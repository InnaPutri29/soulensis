<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Lacak Pesanan: public lookup by order number + email/phone, no login required.
 */
class TrackOrderController extends Controller
{
    public function index(Request $request): Response
    {
        $order = null;
        $notFound = false;

        if ($request->filled(['order_number', 'contact'])) {
            $validated = $request->validate([
                'order_number' => ['required', 'string', 'max:40'],
                'contact' => ['required', 'string', 'max:120'],
            ]);

            $order = Order::where('order_number', $validated['order_number'])
                ->where(fn ($query) => $query
                    ->where('customer_email', $validated['contact'])
                    ->orWhere('customer_phone', $validated['contact']))
                ->with(['items', 'statusLogs'])
                ->first();

            $notFound = $order === null;
        }

        // Completed orders can review each product once (verified buyer).
        $reviewItems = [];
        if ($order?->canBeReviewed()) {
            $reviewed = $order->reviews()->pluck('product_id')->all();
            $reviewItems = $order->items
                ->unique('product_id')
                ->map(fn ($item) => [
                    'product_id' => $item->product_id,
                    'product_name' => $item->product_name,
                    'reviewed' => in_array($item->product_id, $reviewed, true),
                ])
                ->values()
                ->all();
        }

        return Inertia::render('TrackOrder/Index', [
            'reviewItems' => $reviewItems,
            'filters' => $request->only(['order_number', 'contact']),
            'order' => $order?->only([
                'order_number', 'customer_name', 'courier_code', 'courier_service',
                'tracking_number', 'payment_status', 'order_status', 'total_amount',
                'created_at', 'paid_at', 'shipped_at', 'completed_at', 'items', 'statusLogs',
            ]),
            'notFound' => $notFound,
        ]);
    }
}

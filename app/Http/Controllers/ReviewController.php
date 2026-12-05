<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use App\Support\EyewearTypes;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Buyer-submitted reviews from the Lacak Pesanan page. The order number + email/phone pair proves the
 * buyer (no account needed); reviews are marked verified and wait for admin approval before showing.
 */
class ReviewController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order_number' => ['required', 'string', 'max:40'],
            'contact' => ['required', 'string', 'max:120'],
            'product_id' => ['required', 'integer'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'eyewear_type' => ['required', Rule::in(array_keys(EyewearTypes::labels()))],
            'reviewer_name' => ['nullable', 'string', 'max:60'],
            'comment' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $order = Order::where('order_number', $validated['order_number'])
            ->where(fn ($query) => $query
                ->where('customer_email', $validated['contact'])
                ->orWhere('customer_phone', $validated['contact']))
            ->with('items')
            ->first();

        if (! $order || ! $order->canBeReviewed()) {
            throw ValidationException::withMessages(['comment' => __('review.not_allowed')]);
        }

        if (! $order->items->contains('product_id', (int) $validated['product_id'])) {
            throw ValidationException::withMessages(['comment' => __('review.not_allowed')]);
        }

        $alreadyReviewed = Review::where('order_id', $order->id)
            ->where('product_id', $validated['product_id'])
            ->exists();

        if ($alreadyReviewed) {
            throw ValidationException::withMessages(['comment' => __('review.already_reviewed')]);
        }

        Review::create([
            'product_id' => $validated['product_id'],
            'order_id' => $order->id,
            'reviewer_name' => filled($validated['reviewer_name'] ?? null) ? $validated['reviewer_name'] : $order->customer_name,
            'eyewear_type' => $validated['eyewear_type'],
            'rating' => $validated['rating'],
            'comment_id' => $validated['comment'],
            'comment_en' => null,
            'is_verified' => true,
            'is_published' => false,
        ]);

        return back()->with('success', __('review.thanks'));
    }
}

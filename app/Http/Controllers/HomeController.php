<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Beranda: hero, eyewear compatibility, lens showcase, Manual Book guide, reviews & FAQ.
 */
class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $locale = app()->getLocale();

        $products = Product::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (Product $product) => [
                'slug' => $product->slug,
                'lens_type' => $product->lens_type,
                'correction_type' => $product->correction_type,
                'name' => $product->localized('name', $locale),
                'short_name' => $product->shortName($locale),
                'tagline' => $product->localized('tagline', $locale),
                'base_price' => (float) $product->base_price,
                'image' => $product->imageUrls()[0] ?? null,
            ]);

        $reviews = Review::where('is_published', true)
            ->latest()
            ->take(6)
            ->get()
            ->map(fn (Review $review) => [
                'reviewer_name' => $review->reviewer_name,
                'eyewear_type' => $review->eyewear_type,
                'rating' => $review->rating,
                'comment' => $locale === 'en' ? $review->comment_en : $review->comment_id,
            ]);

        return Inertia::render('Home', [
            'products' => $products,
            'reviews' => $reviews,
        ]);
    }
}

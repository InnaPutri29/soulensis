<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Detail Produk: gallery, OS/OD diopter selector, optical warnings, sticky buy bar.
 */
class ProductController extends Controller
{
    /**
     * Semua Produk: full catalog with per-product diopter range for the Minus/Plus filter.
     */
    public function index(): Response
    {
        $locale = app()->getLocale();

        $products = Product::where('is_active', true)
            ->orderBy('sort_order')
            ->with(['variants' => fn ($query) => $query->where('is_active', true)])
            ->get()
            ->map(fn (Product $product) => [
                'slug' => $product->slug,
                'lens_type' => $product->lens_type,
                'correction_type' => $product->correction_type,
                'short_name' => $product->shortName($locale),
                'tagline' => $product->localized('tagline', $locale),
                'base_price' => (float) $product->base_price,
                'image' => $product->imageUrls()[0] ?? null,
                // Weakest power first: -1.00 to -6.00 for minus, +1.00 to +6.00 for plus.
                'diopter_min' => $product->variants->sortBy(fn ($variant) => abs((float) $variant->diopter_value))->first()?->diopter_label,
                'diopter_max' => $product->variants->sortBy(fn ($variant) => abs((float) $variant->diopter_value))->last()?->diopter_label,
                'in_stock' => $product->variants->sum('stock') > 0,
            ]);

        return Inertia::render('Products/Index', [
            'products' => $products,
        ]);
    }

    public function show(string $slug): Response
    {
        $locale = app()->getLocale();

        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['variants' => fn ($query) => $query->where('is_active', true)])
            ->firstOrFail();

        $published = $product->reviews()->where('is_published', true);
        $reviewSummary = [
            'count' => (clone $published)->count(),
            'average' => round((float) (clone $published)->avg('rating'), 1),
        ];
        $reviews = (clone $published)->latest()->take(12)->get()
            ->map(fn (Review $review) => $review->toStorefront($locale));

        return Inertia::render('Products/Show', [
            'reviews' => $reviews,
            'reviewSummary' => $reviewSummary,
            'product' => [
                'id' => $product->id,
                'slug' => $product->slug,
                'lens_type' => $product->lens_type,
                'correction_type' => $product->correction_type,
                'name' => $product->localized('name', $locale),
                'short_name' => $product->shortName($locale),
                'tagline' => $product->localized('tagline', $locale),
                'description' => $product->localized('description', $locale),
                'placement_guide' => $product->localized('placement_guide', $locale),
                'base_price' => (float) $product->base_price,
                'images' => $product->imageUrls(),
                // Weakest power first (-1.00 … -6.00 / +1.00 … +6.00), the way buyers read a prescription.
                'variants' => $product->variants->sortBy(fn (ProductVariant $variant) => abs((float) $variant->diopter_value))->map(fn (ProductVariant $variant) => [
                    'id' => $variant->id,
                    'diopter_label' => $variant->diopter_label,
                    'diopter_value' => (float) $variant->diopter_value,
                    'stock' => $variant->stock,
                    'price_adjustment' => (float) $variant->price_adjustment,
                ])->values(),
            ],
        ]);
    }
}

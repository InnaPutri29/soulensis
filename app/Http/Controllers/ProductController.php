<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Detail Produk: gallery, OS/OD diopter selector, optical warnings, sticky buy bar.
 */
class ProductController extends Controller
{
    public function show(string $slug): Response
    {
        $locale = app()->getLocale();

        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['variants' => fn ($query) => $query->where('is_active', true)])
            ->firstOrFail();

        return Inertia::render('Products/Show', [
            'product' => [
                'id' => $product->id,
                'slug' => $product->slug,
                'lens_type' => $product->lens_type,
                'correction_type' => $product->correction_type,
                'name' => $product->localized('name', $locale),
                'tagline' => $product->localized('tagline', $locale),
                'description' => $product->localized('description', $locale),
                'placement_guide' => $product->localized('placement_guide', $locale),
                'base_price' => (float) $product->base_price,
                'images' => $product->images ?? [],
                'variants' => $product->variants->map(fn (ProductVariant $variant) => [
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

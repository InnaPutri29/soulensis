<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Faq;
use App\Models\InstagramPost;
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
                // Beranda keeps the lifestyle photo; the studio case photo is for the catalog and product pages.
                // A photo uploaded in admin still shows here.
                'image' => $this->landingImage($product->imageUrls()[0] ?? null),
            ]);

        $reviews = Review::where('is_published', true)
            ->with('product')
            ->latest()
            ->take(6)
            ->get()
            ->map(fn (Review $review) => $review->toStorefront($locale));

        return Inertia::render('Home', [
            'products' => $products,
            'reviews' => $reviews,
            'faqs' => Faq::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
                ->map(fn (Faq $faq) => $faq->toStorefront($locale)),
            'instagramPosts' => InstagramPost::where('is_active', true)->orderBy('sort_order')->orderBy('id')->take(10)->get()
                ->map(fn (InstagramPost $post) => $post->toStorefront()),
        ]);
    }

    private function landingImage(?string $image): ?string
    {
        return $image === null || $image === '/images/soulensis-case.jpg' ? '/images/soulensis_product.png' : $image;
    }
}

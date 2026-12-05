<?php

namespace App\Http\Middleware;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $locale = app()->getLocale();
        $cartService = app(CartService::class);

        return [
            ...parent::share($request),
            'locale' => $locale,
            'translations' => fn () => $this->translations($locale),
            'navProducts' => fn () => Product::where('is_active', true)
                ->orderBy('sort_order')
                ->get(['slug', 'correction_type', 'name_id', 'name_en', 'tagline_id', 'tagline_en'])
                ->map(fn (Product $product) => [
                    'slug' => $product->slug,
                    'correction_type' => $product->correction_type,
                    'name' => $product->shortName($locale),
                    'tagline' => $product->localized('tagline', $locale),
                ]),
            'cart' => fn () => $cartService->summarizeForRequest($request, $locale),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
        ];
    }

    /**
     * Load the lang/{locale}.json dictionary for the Vue useTranslation() composable.
     *
     * @return array<string, string>
     */
    private function translations(string $locale): array
    {
        $path = lang_path("{$locale}.json");

        return is_file($path) ? (json_decode(file_get_contents($path), true) ?? []) : [];
    }
}

<?php

namespace App\Http\Middleware;

use App\Models\Page;
use App\Models\Product;
use App\Models\SiteContent;
use App\Services\CartService;
use App\Support\Seo;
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
            'marquee' => fn () => SiteContent::marquee($locale) ?? $this->defaultMarquee($locale),
            'navProducts' => fn () => Product::where('is_active', true)
                ->orderBy('sort_order')
                ->get(['slug', 'correction_type', 'name_id', 'name_en', 'tagline_id', 'tagline_en'])
                ->map(fn (Product $product) => [
                    'slug' => $product->slug,
                    'correction_type' => $product->correction_type,
                    'name' => $product->shortName($locale),
                    'tagline' => $product->localized('tagline', $locale),
                ]),
            // Pages override this with their own title/description/image.
            'seo' => fn () => Seo::make(),
            'footerPages' => fn () => Page::footerLinks($locale),
            'cart' => fn () => $cartService->summarizeForRequest($request, $locale),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
        ];
    }

    /**
     * The lang/{locale}.json dictionary for useTranslation(), with the admin's "Konten Situs" edits on top.
     *
     * @return array<string, string>
     */
    private function translations(string $locale): array
    {
        return [...$this->langFile($locale), ...SiteContent::overrides($locale)];
    }

    /**
     * Marquee phrases from the lang file (marquee.1, marquee.2, ...) when the admin has not set any.
     *
     * @return list<string>
     */
    private function defaultMarquee(string $locale): array
    {
        $lang = $this->langFile($locale);
        $phrases = [];
        for ($n = 1; isset($lang["marquee.{$n}"]); $n++) {
            $phrases[] = $lang["marquee.{$n}"];
        }

        return $phrases;
    }

    /**
     * @return array<string, string>
     */
    private function langFile(string $locale): array
    {
        static $cache = [];

        if (! isset($cache[$locale])) {
            $path = lang_path("{$locale}.json");
            $cache[$locale] = is_file($path) ? (json_decode(file_get_contents($path), true) ?? []) : [];
        }

        return $cache[$locale];
    }
}

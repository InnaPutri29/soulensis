<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Seeds the initial Soulensis admin account, 3 core stick-on lens products,
 * diopter variants (stocked per single piece), starter vouchers, and reviews.
 */
class SoulensisCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAdmin();

        // Supplier diopter list (label => factory code). Minus = CX2630xx, Plus = CX2010xx.
        $myopiaDiopters = [
            '-1.00' => 'CX263009', '-1.25' => 'CX263010', '-1.50' => 'CX263001', '-1.75' => 'CX263011',
            '-2.00' => 'CX263002', '-2.25' => 'CX263012', '-2.50' => 'CX263003', '-2.75' => 'CX263013',
            '-3.00' => 'CX263004', '-3.25' => 'CX263014', '-3.50' => 'CX263005', '-3.75' => 'CX263015',
            '-4.00' => 'CX263006', '-4.50' => 'CX263016', '-5.00' => 'CX263007', '-6.00' => 'CX263008',
        ];

        $readingDiopters = [
            '+1.00' => 'CX201001', '+1.25' => 'CX201002', '+1.50' => 'CX201003', '+1.75' => 'CX201004',
            '+2.00' => 'CX201005', '+2.25' => 'CX201014', '+2.50' => 'CX201006', '+2.75' => 'CX201007',
            '+3.00' => 'CX201008', '+3.50' => 'CX201009', '+4.00' => 'CX201015', '+4.50' => 'CX201010',
            '+5.00' => 'CX201011', '+5.50' => 'CX201012', '+6.00' => 'CX201013',
        ];

        $catalog = [
            [
                'slug' => 'classic-oval',
                'lens_type' => 'classic_oval',
                'correction_type' => 'myopia',
                'name_id' => 'Soulensis Classic Oval (Minus / Myopia)',
                'name_en' => 'Soulensis Classic Oval (Myopia / Nearsightedness)',
                'tagline_id' => 'Lensa ukuran penuh versi original untuk penglihatan jarak jauh sehari-hari.',
                'tagline_en' => 'The original full-size stick-on lens for everyday distance vision.',
                'description_id' => 'Lensa silikon korektif bentuk oval ukuran penuh yang menempel di bagian dalam kacamata non-resep hanya dengan bantuan air bersih. Cocok untuk kacamata fashion harian, sunglasses, maupun goggles olahraga tanpa lem atau residu.',
                'description_en' => 'Full-size oval corrective silicone lenses that bond to the inside of non-prescription eyewear using clean water only. Ideal for everyday glasses, sunglasses, and sports goggles with zero glue or residue.',
                'placement_guide_id' => 'Tempelkan sejajar tepat di bagian tengah masing-masing lensa kacamata non-resep Anda, sejajar dengan posisi pupil saat melihat ke depan.',
                'placement_guide_en' => 'Align directly at the center of each non-prescription eyewear lens, matching your pupil position when looking straight ahead.',
                'base_price' => 149000,
                'images' => ['/images/soulensis_product.png'],
                'sort_order' => 1,
                'sku_prefix' => 'SL-CO',
                'diopters' => $myopiaDiopters,
            ],
            [
                'slug' => 'extended-size',
                'lens_type' => 'extended_size',
                'correction_type' => 'myopia',
                'name_id' => 'Soulensis Extended Size (Minus / Myopia)',
                'name_en' => 'Soulensis Extended Size (Myopia / Wide Coverage)',
                'tagline_id' => 'Lensa ukuran penuh lebih tinggi & sedikit kotak untuk cakupan vertikal lebih luas.',
                'tagline_en' => 'Taller, slightly squarer full-size lens for wider vertical coverage.',
                'description_id' => 'Dirancang dengan dimensi vertikal lebih tinggi dan bentuk sedikit mengotak bagi frame kacamata berdiameter besar, kacamata kerja/utility, dan masker/goggles agar area pandangan korektif lebih lega.',
                'description_en' => 'Designed with a taller, slightly squarer profile for oversized frames, protective utility eyewear, and goggles/masks requiring broader vertical optical coverage.',
                'placement_guide_id' => 'Pastikan ukuran area dalam frame kacamata Anda cukup lega, lalu tekan dari tengah ke luar hingga air dan gelembung keluar sempurna.',
                'placement_guide_en' => 'Ensure sufficient inner frame clearance, then press gently from the center outward to push out excess water and air bubbles.',
                'base_price' => 169000,
                'images' => ['/images/soulensis_product.png'],
                'sort_order' => 2,
                'sku_prefix' => 'SL-EX',
                'diopters' => $myopiaDiopters,
            ],
            [
                'slug' => 'half-moon-reading',
                'lens_type' => 'half_moon',
                'correction_type' => 'reading',
                'name_id' => 'Soulensis Half-Moon Reading (Plus / Baca)',
                'name_en' => 'Soulensis Half-Moon Reading (Plus / Near Vision)',
                'tagline_id' => 'Lensa setengah bulan khusus membaca ponsel, menu, atau dokumen tanpa mengganggu pandangan jauh.',
                'tagline_en' => 'Half-moon near-vision lens designed for reading phones or menus without blocking distance view.',
                'description_id' => 'Lensa baca setengah bulan yang dipasang di bagian bawah lensa kacamata hitam, kacamata safety kerja, atau kacamata non-resep Anda. Praktis untuk melihat teks dekat sambil tetap bebas memandang jauh di bagian atas.',
                'description_en' => 'Half-moon reading lenses placed on the lower inner portion of sunglasses, safety utility glasses, or non-prescription eyewear so you can read close-up text without obstructing distance sight.',
                'placement_guide_id' => 'Pasang di bagian bawah lensa kacamata tepat di bawah pupil dengan jarak simetris dari batang hidung (bridge) kiri & kanan.',
                'placement_guide_en' => 'Place at the lower inner portion of your eyewear directly below the pupil, symmetrically spaced from the bridge on both sides.',
                'base_price' => 139000,
                'images' => ['/images/soulensis_product.png'],
                'sort_order' => 3,
                'sku_prefix' => 'SL-HM',
                'diopters' => $readingDiopters,
            ],
        ];

        foreach ($catalog as $entry) {
            $diopters = $entry['diopters'];
            $skuPrefix = $entry['sku_prefix'];
            unset($entry['diopters'], $entry['sku_prefix']);

            $product = Product::updateOrCreate(
                ['slug' => $entry['slug']],
                array_merge($entry, ['is_active' => true])
            );

            // Deactivate diopters no longer in the supplier list (keeps order history intact).
            $product->variants()
                ->whereNotIn('diopter_label', array_keys($diopters))
                ->update(['is_active' => false]);

            foreach ($diopters as $label => $factoryCode) {
                $numeric = (float) $label;

                ProductVariant::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'diopter_label' => $label,
                    ],
                    [
                        'sku' => "{$skuPrefix}-{$factoryCode}",
                        'diopter_value' => $numeric,
                        'stock' => 20,
                        'low_stock_threshold' => 5,
                        'price_adjustment' => 0,
                        'is_active' => true,
                    ]
                );
            }
        }

        Voucher::updateOrCreate(
            ['code' => 'SOULENSIS10'],
            [
                'name_id' => 'Diskon Perkenalan 10%',
                'name_en' => '10% Welcome Discount',
                'type' => 'percentage',
                'value' => 10,
                'min_order_amount' => 100000,
                'max_discount_amount' => 50000,
                'usage_limit' => 500,
                'is_active' => true,
            ]
        );

        Voucher::updateOrCreate(
            ['code' => 'HEMAT20K'],
            [
                'name_id' => 'Potongan Langsung Rp20.000',
                'name_en' => 'Rp20,000 Instant Off',
                'type' => 'fixed',
                'value' => 20000,
                'min_order_amount' => 180000,
                'max_discount_amount' => null,
                'usage_limit' => 200,
                'is_active' => true,
            ]
        );

        $classic = Product::where('slug', 'classic-oval')->first();
        $extended = Product::where('slug', 'extended-size')->first();
        $halfMoon = Product::where('slug', 'half-moon-reading')->first();

        $reviews = [
            [
                'product_id' => $halfMoon?->id,
                'reviewer_name' => 'Raka Pratama',
                'eyewear_type' => 'sunglasses',
                'rating' => 5,
                'comment_id' => 'Dipasang di sunglasses favorit buat baca Google Maps & menu saat liburan, nempel kuat pakai air dan tidak meninggalkan bekas lem.',
                'comment_en' => 'Fitted inside my favorite sunglasses for reading maps and menus outdoors—sticks cleanly with water and leaves zero residue.',
            ],
            [
                'product_id' => $classic?->id,
                'reviewer_name' => 'Nadia Kusuma',
                'eyewear_type' => 'glasses',
                'rating' => 5,
                'comment_id' => 'Mata kiri -1.50 dan kanan -2.00 bisa pilih beda dioptri langsung. Praktis banget pindah-pindah ke frame fashion non-resep.',
                'comment_en' => 'Ordered -1.50 left and -2.00 right separately. Super convenient to switch onto my non-prescription fashion frames.',
            ],
            [
                'product_id' => $extended?->id,
                'reviewer_name' => 'Budi Santoso',
                'eyewear_type' => 'utility',
                'rating' => 5,
                'comment_id' => 'Pakai di kacamata safety proyek. Ukuran Extended pas, pandangan luas dan tetap aman tanpa harus pesan kacamata safety resep mahal.',
                'comment_en' => 'Used inside my workshop safety glasses. Extended Size fits nicely with wide coverage at a fraction of prescription safety eyewear cost.',
            ],
            [
                'product_id' => $classic?->id,
                'reviewer_name' => 'Dimas Wijaya',
                'eyewear_type' => 'goggles',
                'rating' => 5,
                'comment_id' => 'Buat goggles sepeda & lari pagi sangat membantu melihat rambu jauh dengan jelas.',
                'comment_en' => 'Great inside cycling goggles for clear distance vision on morning rides.',
            ],
        ];

        foreach ($reviews as $review) {
            if (! $review['product_id']) {
                continue;
            }

            Review::firstOrCreate(
                [
                    'product_id' => $review['product_id'],
                    'reviewer_name' => $review['reviewer_name'],
                ],
                array_merge($review, [
                    'is_verified' => true,
                    'is_published' => true,
                ])
            );
        }
    }

    /**
     * Admin login from .env (ADMIN_EMAIL / ADMIN_PASSWORD). Without ADMIN_PASSWORD a new account gets
     * "password" only in local/testing; elsewhere a random one (set ADMIN_PASSWORD and re-seed to choose it).
     */
    private function seedAdmin(): void
    {
        $admin = User::firstOrNew(['email' => config('soulensis.admin.email')]);
        $password = config('soulensis.admin.password');

        if (filled($password)) {
            $admin->password = Hash::make($password);
        } elseif (! $admin->exists) {
            $admin->password = Hash::make(app()->environment('local', 'testing') ? 'password' : Str::random(32));
        }

        $admin->forceFill([
            'name' => $admin->name ?: 'Admin Soulensis',
            'is_admin' => true,
            'email_verified_at' => $admin->email_verified_at ?? now(),
        ])->save();
    }
}

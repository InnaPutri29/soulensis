<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Which lang keys the admin can edit on "Teks Website", grouped into tabs, with readable labels.
 * Keys come straight from lang/id.json so new copy added there shows up automatically.
 */
class SiteContentSections
{
    /**
     * Tab label => lang key prefixes.
     */
    private const SECTIONS = [
        'Hero' => ['hero.'],
        'Kompatibilitas' => ['compat.'],
        'Sebelum/Sesudah' => ['compare.'],
        'Katalog' => ['catalog.eyebrow', 'catalog.title', 'catalog.subtitle'],
        'Panduan' => ['guide.'],
        'Ulasan & FAQ' => ['reviews.', 'faq.eyebrow', 'faq.title'],
        'Instagram' => ['instagram.'],
        'WhatsApp' => ['whatsapp.'],
        'Footer' => ['footer.'],
        'SEO' => ['seo.'],
    ];

    private const WORDS = [
        'eyebrow' => 'Label kecil', 'title' => 'Judul', 'subtitle' => 'Subjudul', 'desc' => 'Deskripsi', 'description' => 'Deskripsi (Google & preview link)',
        'badge' => 'Badge', 'cta' => 'Tombol', 'shop' => 'belanja', 'guide' => 'panduan', 'pill' => 'Chip',
        'tab' => 'Tab', 'install' => 'pemasangan', 'precision' => 'presisi', 'care' => 'perawatan',
        'prep' => 'Persiapan', 'step' => 'Langkah', 'prec' => 'Presisi', 'tip' => 'Tips', 'stick' => 'menempel',
        'warning' => 'Peringatan', 'tagline' => 'Tagline', 'rights' => 'Hak cipta', 'glasses' => 'Kacamata harian',
        'utility' => 'Kacamata kerja', 'sunglasses' => 'Kacamata hitam', 'goggles' => 'Goggles',
        'before' => 'Label sebelum', 'after' => 'Label sesudah', 'scene' => 'Tab', 'distance' => 'jarak jauh', 'reading' => 'baca dekat', 'note' => 'Catatan', 'drag' => 'Label aksesibilitas',
        'attached' => 'saat terpasang', 'removed' => 'saat dilepas', 'avoid' => 'yang dihindari', 'reuse' => 'pakai ulang',
        'handle' => 'Nama akun', 'url' => 'Link profil', 'view' => 'Label aksesibilitas', 'post' => 'post',
        'number' => 'Nomor WhatsApp admin', 'status' => 'Status', 'greeting' => 'Sapaan di pop-up', 'message' => 'Pesan awal otomatis', 'close' => 'Label tombol tutup',
    ];

    /**
     * @return array<string, list<string>> tab label => keys
     */
    public static function sections(): array
    {
        $keys = array_keys(self::defaults('id'));

        return collect(self::SECTIONS)
            ->map(fn (array $prefixes) => array_values(array_filter(
                $keys,
                fn (string $key) => collect($prefixes)->contains(fn (string $prefix) => str_ends_with($prefix, '.')
                    ? str_starts_with($key, $prefix)
                    : $key === $prefix),
            )))
            ->filter()
            ->all();
    }

    /**
     * "guide.step_2_title" => "Langkah 2 · Judul".
     */
    public static function label(string $key): string
    {
        $label = collect(explode('_', Str::after($key, '.')))
            ->map(fn (string $word) => self::WORDS[$word] ?? $word)
            ->join(' ');

        // "Langkah 2 Judul" => "Langkah 2 · Judul"
        $label = preg_replace('/ (\d+) (?=\S)/', ' $1 · ', $label);

        return Str::ucfirst($label);
    }

    /**
     * @return array<string, string>
     */
    public static function defaults(string $locale): array
    {
        static $cache = [];

        if (! isset($cache[$locale])) {
            $path = lang_path("{$locale}.json");
            $cache[$locale] = is_file($path) ? (json_decode(file_get_contents($path), true) ?? []) : [];
        }

        return $cache[$locale];
    }

    /**
     * Lang keys contain dots, which Livewire state paths cannot hold.
     */
    public static function field(string $key): string
    {
        return str_replace('.', '__', $key);
    }
}

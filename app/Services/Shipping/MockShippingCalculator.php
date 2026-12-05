<?php

namespace App\Services\Shipping;

use App\Contracts\ShippingCalculatorInterface;
use Illuminate\Validation\ValidationException;

/**
 * Local Indonesian domestic shipping calculator simulating JNE, J&T, and SiCepat rates.
 */
class MockShippingCalculator implements ShippingCalculatorInterface
{
    /**
     * @var array<string, array{city_code: string, city_name: string, province_name: string, postal_code: string, zone_multiplier: float, base_days: int}>
     */
    private const DESTINATIONS = [
        'JKT-SEL' => [
            'city_code' => 'JKT-SEL',
            'city_name' => 'Jakarta Selatan',
            'province_name' => 'DKI Jakarta',
            'postal_code' => '12190',
            'zone_multiplier' => 1.0,
            'base_days' => 1,
        ],
        'JKT-PUS' => [
            'city_code' => 'JKT-PUS',
            'city_name' => 'Jakarta Pusat',
            'province_name' => 'DKI Jakarta',
            'postal_code' => '10110',
            'zone_multiplier' => 1.0,
            'base_days' => 1,
        ],
        'TGR-KOT' => [
            'city_code' => 'TGR-KOT',
            'city_name' => 'Tangerang',
            'province_name' => 'Banten',
            'postal_code' => '15111',
            'zone_multiplier' => 1.1,
            'base_days' => 1,
        ],
        'BGR-KOT' => [
            'city_code' => 'BGR-KOT',
            'city_name' => 'Bogor',
            'province_name' => 'Jawa Barat',
            'postal_code' => '16111',
            'zone_multiplier' => 1.1,
            'base_days' => 1,
        ],
        'BKS-KOT' => [
            'city_code' => 'BKS-KOT',
            'city_name' => 'Bekasi',
            'province_name' => 'Jawa Barat',
            'postal_code' => '17111',
            'zone_multiplier' => 1.1,
            'base_days' => 1,
        ],
        'BDG-KOT' => [
            'city_code' => 'BDG-KOT',
            'city_name' => 'Bandung',
            'province_name' => 'Jawa Barat',
            'postal_code' => '40111',
            'zone_multiplier' => 1.3,
            'base_days' => 2,
        ],
        'SMG-KOT' => [
            'city_code' => 'SMG-KOT',
            'city_name' => 'Semarang',
            'province_name' => 'Jawa Tengah',
            'postal_code' => '50132',
            'zone_multiplier' => 1.6,
            'base_days' => 2,
        ],
        'YOG-KOT' => [
            'city_code' => 'YOG-KOT',
            'city_name' => 'Yogyakarta',
            'province_name' => 'DI Yogyakarta',
            'postal_code' => '55111',
            'zone_multiplier' => 1.7,
            'base_days' => 2,
        ],
        'SBY-KOT' => [
            'city_code' => 'SBY-KOT',
            'city_name' => 'Surabaya',
            'province_name' => 'Jawa Timur',
            'postal_code' => '60111',
            'zone_multiplier' => 1.8,
            'base_days' => 2,
        ],
        'DPS-KOT' => [
            'city_code' => 'DPS-KOT',
            'city_name' => 'Denpasar',
            'province_name' => 'Bali',
            'postal_code' => '80111',
            'zone_multiplier' => 2.3,
            'base_days' => 3,
        ],
        'MDN-KOT' => [
            'city_code' => 'MDN-KOT',
            'city_name' => 'Medan',
            'province_name' => 'Sumatera Utara',
            'postal_code' => '20111',
            'zone_multiplier' => 2.6,
            'base_days' => 3,
        ],
        'MKS-KOT' => [
            'city_code' => 'MKS-KOT',
            'city_name' => 'Makassar',
            'province_name' => 'Sulawesi Selatan',
            'postal_code' => '90111',
            'zone_multiplier' => 3.0,
            'base_days' => 4,
        ],
    ];

    public function destinations(): array
    {
        return array_values(array_map(
            fn (array $dest) => [
                'city_code' => $dest['city_code'],
                'city_name' => $dest['city_name'],
                'province_name' => $dest['province_name'],
                'postal_code' => $dest['postal_code'],
            ],
            self::DESTINATIONS
        ));
    }

    public function calculateRates(string $cityCode, int $weightGrams = 100, ?string $postalCode = null): array
    {
        if (! isset(self::DESTINATIONS[$cityCode])) {
            throw ValidationException::withMessages([
                'city_code' => 'Kota tujuan tidak ditemukan.',
            ]);
        }

        $dest = self::DESTINATIONS[$cityCode];
        $kg = max(1, (int) ceil($weightGrams / 1000));
        $m = $dest['zone_multiplier'];
        $days = $dest['base_days'];

        $roundThousand = fn (float $amount): float => (float) (ceil($amount / 1000) * 1000);

        return [
            [
                'courier_code' => 'jne',
                'courier_name' => 'JNE',
                'service' => 'JNE REG',
                'description' => 'Layanan Reguler',
                'cost' => $roundThousand(10000 * $m * $kg),
                'etd' => "{$days}-".($days + 1).' hari',
            ],
            [
                'courier_code' => 'jne',
                'courier_name' => 'JNE',
                'service' => 'JNE YES',
                'description' => 'Yakin Esok Sampai',
                'cost' => $roundThousand(18000 * $m * $kg),
                'etd' => '1 hari',
            ],
            [
                'courier_code' => 'jnt',
                'courier_name' => 'J&T Express',
                'service' => 'J&T EZ',
                'description' => 'Reguler Express',
                'cost' => $roundThousand(10500 * $m * $kg),
                'etd' => "{$days}-".($days + 1).' hari',
            ],
            [
                'courier_code' => 'sicepat',
                'courier_name' => 'SiCepat',
                'service' => 'SiCepat REG',
                'description' => 'Layanan Reguler',
                'cost' => $roundThousand(9500 * $m * $kg),
                'etd' => "{$days}-".($days + 2).' hari',
            ],
            [
                'courier_code' => 'sicepat',
                'courier_name' => 'SiCepat',
                'service' => 'SiCepat BEST',
                'description' => 'Besok Sampai Tujuan',
                'cost' => $roundThousand(16000 * $m * $kg),
                'etd' => '1 hari',
            ],
        ];
    }
}

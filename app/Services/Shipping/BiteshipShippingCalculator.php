<?php

namespace App\Services\Shipping;

use App\Contracts\ShippingCalculatorInterface;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Production shipping calculator integrating with Biteship courier rates API.
 */
class BiteshipShippingCalculator implements ShippingCalculatorInterface
{
    public function __construct(private readonly MockShippingCalculator $fallbackDestinations) {}

    public function destinations(): array
    {
        return $this->fallbackDestinations->destinations();
    }

    public function calculateRates(string $cityCode, int $weightGrams = 100, ?string $postalCode = null): array
    {
        $apiKey = (string) config('soulensis.shipping.biteship.api_key');

        if ($apiKey === '') {
            throw new RuntimeException('BITESHIP_API_KEY is not configured.');
        }

        $destinationPostal = $postalCode;
        if (! $destinationPostal) {
            $match = collect($this->destinations())->firstWhere('city_code', $cityCode);
            $destinationPostal = $match['postal_code'] ?? '';
        }

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->post('https://api.biteship.com/v1/rates/couriers', [
                'origin_postal_code' => (int) config('soulensis.shipping.biteship.origin_postal_code', 12190),
                'destination_postal_code' => (int) $destinationPostal,
                'couriers' => (string) config('soulensis.shipping.biteship.couriers', 'jne,jnt,sicepat'),
                'items' => [
                    [
                        'name' => 'Soulensis Stick-On Lenses',
                        'value' => 150000,
                        'weight' => max(50, $weightGrams),
                        'quantity' => 1,
                    ],
                ],
            ]);

        if ($response->failed()) {
            throw new RuntimeException('Biteship rates error: '.$response->body());
        }

        $pricing = $response->json('pricing', []);

        return collect($pricing)->map(fn (array $rate) => [
            'courier_code' => (string) ($rate['courier_code'] ?? ''),
            'courier_name' => (string) ($rate['courier_name'] ?? ''),
            'service' => trim(($rate['courier_name'] ?? '').' '.($rate['courier_service_name'] ?? '')),
            'description' => (string) ($rate['description'] ?? ''),
            'cost' => (float) ($rate['price'] ?? 0),
            'etd' => (string) ($rate['duration'] ?? '-'),
        ])->values()->all();
    }
}

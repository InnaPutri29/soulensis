<?php

namespace App\Contracts;

/**
 * Contract for shipping rate calculation drivers (local mock or Biteship API).
 */
interface ShippingCalculatorInterface
{
    /**
     * Return supported domestic destination cities for checkout selection.
     *
     * @return array<int, array{city_code: string, city_name: string, province_name: string, postal_code: string}>
     */
    public function destinations(): array;

    /**
     * Calculate available courier services and rates for a destination city.
     *
     * @return array<int, array{courier_code: string, courier_name: string, service: string, description: string, cost: float, etd: string}>
     */
    public function calculateRates(string $cityCode, int $weightGrams = 100, ?string $postalCode = null): array;
}

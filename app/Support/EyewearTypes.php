<?php

namespace App\Support;

/**
 * Eyewear a lens is used in (review metadata), with Indonesian admin labels.
 */
class EyewearTypes
{
    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            'glasses' => 'Kacamata Harian',
            'utility' => 'Kacamata Kerja',
            'sunglasses' => 'Kacamata Hitam',
            'goggles' => 'Goggles & Masker',
        ];
    }
}

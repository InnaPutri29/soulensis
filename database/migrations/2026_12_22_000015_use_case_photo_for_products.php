<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Product photos: replace the old sky photo with the studio photo of the Soulensis case.
 * Only rows still using the old default photo are changed (photos uploaded in admin stay).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('products')
            ->where('images', 'like', '%soulensis\_product.png%')
            ->update(['images' => json_encode(['/images/soulensis-case.jpg'], JSON_UNESCAPED_SLASHES)]);
    }

    public function down(): void
    {
        DB::table('products')
            ->where('images', 'like', '%soulensis-case.jpg%')
            ->update(['images' => json_encode(['/images/soulensis_product.png'], JSON_UNESCAPED_SLASHES)]);
    }
};

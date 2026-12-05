<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('lens_type'); // classic_oval | extended_size | half_moon
            $table->string('correction_type'); // myopia | reading
            $table->string('name_id');
            $table->string('name_en');
            $table->string('tagline_id')->nullable();
            $table->string('tagline_en')->nullable();
            $table->text('description_id');
            $table->text('description_en');
            $table->text('placement_guide_id')->nullable();
            $table->text('placement_guide_en')->nullable();
            $table->decimal('base_price', 12, 2);
            $table->json('images')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

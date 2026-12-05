<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Customer-submitted reviews: link to the order (verified buyer, one review per product per order),
 * English text becomes optional, and new reviews wait for admin approval.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->foreignId('order_id')->nullable()->after('product_id')->constrained()->nullOnDelete();
            $table->text('comment_en')->nullable()->change();
            $table->boolean('is_published')->default(false)->change();
            $table->unique(['order_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropUnique(['order_id', 'product_id']);
            $table->dropConstrainedForeignId('order_id');
            $table->boolean('is_published')->default(true)->change();
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Admin-editable site copy: per-key overrides of the lang/*.json text, plus FAQ entries
 * (moved from lang files into the database so the admin can add, edit, reorder and delete them).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_contents', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->longText('value_id')->nullable();
            $table->longText('value_en')->nullable();
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->text('question_id');
            $table->text('question_en')->nullable();
            $table->text('answer_id');
            $table->text('answer_en')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Carry over the existing FAQ copy.
        $id = $this->lang('id');
        $en = $this->lang('en');
        for ($n = 1; isset($id["faq.q{$n}"]); $n++) {
            DB::table('faqs')->insert([
                'question_id' => $id["faq.q{$n}"],
                'question_en' => $en["faq.q{$n}"] ?? null,
                'answer_id' => $id["faq.a{$n}"] ?? '',
                'answer_en' => $en["faq.a{$n}"] ?? null,
                'sort_order' => $n,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('site_contents');
    }

    /**
     * @return array<string, string>
     */
    private function lang(string $locale): array
    {
        $path = lang_path("{$locale}.json");

        return is_file($path) ? (json_decode(file_get_contents($path), true) ?? []) : [];
    }
};

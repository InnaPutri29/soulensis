<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * FAQ entry shown on Beranda, managed from the admin.
 */
class Faq extends Model
{
    protected $fillable = [
        'question_id',
        'question_en',
        'answer_id',
        'answer_en',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return array{id: int, question: string, answer: string}
     */
    public function toStorefront(string $locale): array
    {
        $english = $locale === 'en';

        return [
            'id' => $this->id,
            'question' => $english && filled($this->question_en) ? $this->question_en : $this->question_id,
            'answer' => $english && filled($this->answer_en) ? $this->answer_en : $this->answer_id,
        ];
    }
}

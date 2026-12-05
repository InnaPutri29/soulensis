<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * A photo in the "Instagram" grid on Beranda, uploaded by the admin and linked to the real post.
 */
class InstagramPost extends Model
{
    protected $fillable = ['image', 'url', 'caption', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function imageUrl(): string
    {
        return Str::startsWith($this->image, ['/', 'http://', 'https://']) ? $this->image : '/storage/'.ltrim($this->image, '/');
    }

    /**
     * @return array{id: int, image: string, url: ?string, caption: ?string}
     */
    public function toStorefront(): array
    {
        return [
            'id' => $this->id,
            'image' => $this->imageUrl(),
            'url' => $this->url,
            'caption' => $this->caption,
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class PageSection extends Model
{
    use HasTranslations;

    protected $fillable = ['page', 'key', 'title', 'subtitle', 'content', 'image', 'button_text', 'button_url', 'badge', 'sort_order', 'is_active'];

    public array $translatable = ['title', 'subtitle', 'content', 'button_text'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePage($query, string $page)
    {
        return $query->where('page', $page);
    }
}

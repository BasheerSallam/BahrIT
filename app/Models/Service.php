<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Service extends Model
{
    use HasTranslations;

    protected $fillable = ['name', 'description', 'slug', 'icon', 'featured_image', 'sort_order', 'is_active', 'is_featured'];

    public array $translatable = ['name', 'description', 'slug'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }
}

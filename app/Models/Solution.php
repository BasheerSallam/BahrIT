<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Solution extends Model
{
    use HasTranslations;

    protected $fillable = ['name', 'description', 'slug', 'icon', 'sort_order', 'is_active'];

    public array $translatable = ['name', 'description', 'slug'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}

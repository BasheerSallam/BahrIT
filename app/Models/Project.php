<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Project extends Model
{
    use HasTranslations;

    protected $fillable = ['title', 'short_description', 'full_description', 'project_date', 'client_name', 'cover_image', 'video_url', 'company_name', 'company_logo', 'company_website', 'gallery', 'pdfs', 'documents', 'sort_order', 'is_active'];

    public array $translatable = ['title', 'short_description', 'full_description', 'client_name', 'company_name'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'project_date' => 'date',
            'gallery' => 'array',
            'pdfs' => 'array',
            'documents' => 'array',
        ];
    }
}

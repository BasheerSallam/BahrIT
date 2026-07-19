<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Video extends Model
{
    use HasTranslations;

    protected $fillable = [
        'course_id', 'title', 'url', 'type', 'duration', 'recorded_date', 'sort_order',
    ];

    public array $translatable = ['title'];

    protected function casts(): array
    {
        return [
            'recorded_date' => 'date',
        ];
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Course extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title', 'short_description', 'full_description', 'image', 'trainer',
        'hours', 'start_date', 'end_date', 'registration_url', 'workshop_url',
        'status', 'target_audience', 'sort_order', 'is_active', 'is_archived',
    ];

    public array $translatable = ['title', 'short_description', 'full_description', 'trainer', 'target_audience'];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
            'is_archived' => 'boolean',
        ];
    }

    public function sessions()
    {
        return $this->hasMany(CourseSession::class)->orderBy('sort_order')->orderBy('date');
    }

    public function videos()
    {
        return $this->hasMany(Video::class)->orderBy('sort_order');
    }

    public function participants()
    {
        return $this->belongsToMany(Participant::class, 'course_participant')
            ->withPivot(['registered_at', 'attendance_percentage', 'completion_status'])
            ->withTimestamps();
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
}

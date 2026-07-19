<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class CourseSession extends Model
{
    use HasTranslations;

    protected $table = 'course_sessions';

    protected $fillable = [
        'course_id', 'title', 'date', 'start_time', 'end_time',
        'meeting_url', 'recording_url', 'attachments', 'sort_order',
    ];

    public array $translatable = ['title'];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'start_time' => 'string',
            'end_time' => 'string',
            'attachments' => 'array',
        ];
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    protected $fillable = ['name', 'phone', 'email'];

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_participant')
            ->withPivot(['registered_at', 'attendance_percentage', 'completion_status'])
            ->withTimestamps();
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
}

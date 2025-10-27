<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'student_id',
        'title',
        'description',
        'due_date',
        'is_completed',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public static function upcomingForStudent($studentId)
    {
        return self::where('student_id', $studentId)
            ->where('is_completed', false)
            ->where('due_date', '>', now())
            ->orderBy('due_date');
    }

    public function getIsOverdueAttribute()
    {
        return !$this->is_completed && $this->due_date < now();
    }
}

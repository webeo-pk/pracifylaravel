<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseProgress extends Model
{
    use HasFactory;

    protected $table = 'course_progress';

    protected $fillable = [
        'student_id',
        'course_id',
        'progress_percentage',
        'last_accessed_at',
    ];

    protected $casts = [
        'last_accessed_at' => 'datetime',
        'progress_percentage' => 'decimal:2',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public static function dailyGoalProgress($studentId)
    {
        return (float) self::where('student_id', $studentId)
            ->whereDate('last_accessed_at', today())
            ->avg('progress_percentage') ?? 0;
    }

    public static function chartData($studentId)
    {
        return self::where('student_id', $studentId)
            ->orderBy('last_accessed_at')
            ->get(['last_accessed_at', 'progress_percentage'])
            ->map(function ($item) {
                return [
                    'date' => $item->last_accessed_at->format('Y-m-d'),
                    'progress' => (float) $item->progress_percentage
                ];
            });
    }
}

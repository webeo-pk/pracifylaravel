<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'student_id',
        'teacher_id',
        'amount_paid',
        'payment_status',
        'stripe_payment_id',
        'progress',
    ];

    protected $attributes = [
        'progress' => 0,
    ];

    // Relationships
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopeForStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    // Static methods for Dashboard
    public static function activeCoursesCount($studentId)
    {
        return self::forStudent($studentId)->active()->count();
    }

    public static function recentCourses($studentId)
    {
        return self::forStudent($studentId)
            ->with('course')
            ->latest()
            ->limit(3);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'student_id',
        'teacher_id',
        'amount',
        'admin_commission',
        'teacher_earning',
        'stripe_payment_id'
    ];

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

}

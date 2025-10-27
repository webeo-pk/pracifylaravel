<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = ['teacher_id', 'title', 'description', 'price', 'thumbnail', 'status'];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');}

        // app/Models/Course.php
public function certificates()
{
    return $this->hasMany(Certificate::class);
}

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getEarningsAttribute()
    {
        return $this->enrollments->sum('amount_paid');
    }
}

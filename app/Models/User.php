<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'first_name', 'last_name', 'email', 'password', 'role', 'phone',
        'gender', 'nic_number', 'qualification', 'address', 'nic_front',
        'nic_back', 'company_name', 'website', 'representative_role',
        'cnic_front', 'cnic_back', 'avatar' // Added avatar field
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    public function hasPurchased($course)
{
    return $this->enrollments()
                ->where('course_id', $course->id)
                ->where('payment_status', 'completed')
                ->exists();
}

    public function courses()
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class, 'teacher_id');
    }

public function getFullNameAttribute()
{
    return "{$this->first_name} {$this->last_name}";
}

public function enrollments()
{
    return $this->hasMany(Enrollment::class, 'student_id')
                ->with('course')
                ->where('payment_status', 'completed');
}




 public function messagesSent()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

 public function messagesReceived()
    {
        return $this->hasMany(Message::class, 'recipient_id');
    }

public function getAvatarUrlAttribute()
{
    return $this->avatar
        ? Storage::url($this->avatar)
        : asset('images/default-avatar.png');
}
public function isTeacher()
{
    return $this->role === 'teacher';
}
public function progress()
    {
        return $this->hasMany(CourseProgress::class, 'student_id');
    }
     public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class, 'student_id');
    }
}

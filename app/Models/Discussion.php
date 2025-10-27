<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discussion extends Model
{
    protected $fillable = ['course_id', 'student_id', 'content', 'parent_id'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function replies()
    {
        return $this->hasMany(Discussion::class, 'parent_id');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Display the student's enrolled courses.
     */
    public function myCourses()
    {
        return app('App\Http\Controllers\Student\DashboardController')->myCourses();
    }
}

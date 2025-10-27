<?php

namespace App\Http\Controllers\Student;

use App\Models\Certificate;
use App\Models\Assignment;
use App\Models\Enrollment;
use App\Models\CourseProgress;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $studentId = Auth::id();

        return view('student.dashboard', [
            // Basic counts
            'activeCourses' => Enrollment::where('student_id', $studentId)
                              ->where('payment_status', 'active')
                              ->count(),

            'completedCourses' => Certificate::where('student_id', $studentId)->count(),

            'averageProgress' => CourseProgress::where('student_id', $studentId)
                                ->avg('progress_percentage') ?? 0,

            // Assignments (safe query)
            'assignments' => $this->getStudentAssignments($studentId, 3),

            // Recent courses
            'recentCourses' => Enrollment::with('course')
                               ->where('student_id', $studentId)
                               ->latest()
                               ->limit(3)
                               ->get()
        ]);
    }

    private function getStudentAssignments($studentId, $limit = null)
    {
        $query = \Schema::hasColumn('assignments', 'student_id')
            ? Assignment::where('student_id', $studentId)
            : Assignment::whereIn('course_id',
                Enrollment::where('student_id', $studentId)->pluck('course_id'));

        if ($limit) {
            $query->limit($limit);
        }

        return $query->orderBy('due_date')->get();
    }
}

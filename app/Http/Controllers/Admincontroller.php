<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Post;
use App\Models\Payment;
use App\Models\Withdrawal;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Dashboard Overview
    public function dashboard()
    {
        $totalStudents = User::where('role', 'student')->count();
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalCourses = Course::count();
        $adminEarnings = Payment::sum('admin_commission');
        $totalRevenue = Payment::sum('amount');
        $pendingWithdrawals = Withdrawal::where('status', 'pending')->count();
        $pendingCourses = Course::where('status', 'pending')->with('teacher')->get();
        $totalEnrollments = Enrollment::count();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalTeachers',
            'totalCourses',
            'adminEarnings',
            'pendingWithdrawals',
            'pendingCourses',
            'totalRevenue',
            'totalEnrollments'
        ));
    }

    // Delete User
    public function deleteUser(User $user)
    {
        $user->delete();
        return back()->with('success', 'User deleted successfully!');
    }

    // Approve Course
    public function approveCourse(Course $course)
    {
        $course->update(['status' => 'approved']);
        return back()->with('success', 'Course approved!');
    }

    // Reject Course
    public function rejectCourse(Course $course)
    {
        $course->update(['status' => 'rejected']);
        return back()->with('success', 'Course rejected!');
    }

    // Delete Post
    public function deletePost(Post $post)
    {
        $post->delete();
        return back()->with('success', 'Post deleted!');
    }

    // Update Withdrawal Status
    public function updateWithdrawal(Request $request, Withdrawal $withdrawal)
    {
        $validated = $request->validate(['status' => 'required|in:approved,rejected']);
        $withdrawal->update($validated);
        return back()->with('success', 'Withdrawal status updated!');
    }

    // List Users
    public function users()
    {
        $users = User::where('role', '!=', 'admin')->get();
        return view('admin.users', compact('users'));
    }

    // List Courses
    public function courses()
    {
        $courses = Course::with('teacher')->get();
        return view('admin.courses', compact('courses'));
    }

    // List Posts
    public function posts()
    {
        $posts = Post::with('user')->get();
        return view('admin.posts', compact('posts'));
    }

    // List Withdrawals
    public function withdrawals()
    {
        $withdrawals = Withdrawal::with('teacher')->latest()->get();
    $totalPayouts = Withdrawal::where('status', 'approved')->sum('amount');

    return view('admin.withdrawals', compact('withdrawals', 'totalPayouts'));
    }
}

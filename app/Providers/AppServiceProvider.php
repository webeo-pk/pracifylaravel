<?php

namespace App\Providers;
    // In AppServiceProvider.php
use App\Models\Course;
use App\Models\Withdrawal;
use App\Models\Payment;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
  

public function boot()
{
    View::composer('layouts.teacher', function ($view) {
        if (Auth::check() && Auth::user()->isTeacher()) {
            $teacherId = Auth::id();
            
            $view->with([
                'courses' => Course::where('teacher_id', $teacherId)
                    ->withCount('enrollments')
                    ->latest()
                    ->get(),
                'balance' => app(TeacherController::class)->calculateBalance(),
                'pendingWithdrawals' => Withdrawal::where('teacher_id', $teacherId)
                    ->where('status', 'pending')
                    ->sum('amount'),
                'totalEarnings' => Payment::where('teacher_id', $teacherId)
                    ->sum('teacher_earning')
            ]);
        }
    });
}
}

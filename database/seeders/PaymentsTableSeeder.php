<?php

namespace Database\Seeders;
use App\Models\Payment;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */


public function run() {
    // Get a course and a student
    $course = Course::first();
    $student = User::where('role', 'student')->first();

    if ($course && $student) {
        Payment::create([
            'course_id' => $course->id,
            'student_id' => $student->id,
            'amount' => 1000.00,
            'admin_commission' => 300.00, // 30% of 1000
            'teacher_earning' => 700.00, // 70% of 1000
        ]);
    }
}
}

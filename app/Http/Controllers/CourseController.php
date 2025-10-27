<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Illuminate\Support\Facades\Auth;



class CourseController extends Controller
{
    /**
     * Display all approved courses.
     */
    public function index()
    {
        $courses = Course::where('status', 'approved')->get();
        return view('home_courses', compact('courses'));
    }

    /**
     * Enroll a student in a course.
     */

    public function enroll(Request $request, $courseId)
    {
        // Check if the user is authenticated
        if (!Auth::check()) {
            // Redirect unauthenticated users to the registration page
            return redirect()->route('register')->with('error', 'Please register or log in to enroll in this course.');
        }

        $course = Course::findOrFail($courseId);

        // Redirect to Stripe Checkout
        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $course->title,
                    ],
                    'unit_amount' => $course->price * 100, // Amount in cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('student.mycourses'), // Redirect after successful payment
            'cancel_url' => route('index'), // Redirect if payment is canceled
        ]);

        return redirect($session->url);
    }
}

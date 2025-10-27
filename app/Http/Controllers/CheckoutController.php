<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    public function checkout(Course $course)
    {
        return view('checkout', [
            'course' => $course,
            'stripeKey' => config('services.stripe.key')
        ]);
    }

    public function processPayment(Request $request)
    {
        try {
            $request->validate([
                'course_id' => 'required|exists:courses,id',
                'payment_method_id' => 'required'
            ]);

            $course = Course::findOrFail($request->course_id);
            $user = Auth::user();

            // Create Payment Intent with corrected parameters
            $paymentIntent = PaymentIntent::create([
                'amount' => $course->price * 100,
                'currency' => 'usd',
                'payment_method' => $request->payment_method_id,
                'automatic_payment_methods' => [
                    'enabled' => true,
                    'allow_redirects' => 'never',
                ],
                'metadata' => [
                    'course_id' => $course->id,
                    'student_id' => $user->id,
                    'teacher_id' => $course->teacher_id,
                ],
                'confirm' => true,
            ]);

            // Handle payment states
            if ($paymentIntent->status === 'requires_action') {
                return response()->json([
                    'requires_action' => true,
                    'payment_intent_client_secret' => $paymentIntent->client_secret
                ]);
            }

            if ($paymentIntent->status === 'succeeded') {
                $this->recordPayment($paymentIntent, $course, $user);
                return response()->json([
                    'success' => true,
                    'redirect' => route('student.dashboard') // Updated redirect
                ]);
            }

            return response()->json(['error' => 'Unexpected payment status'], 400);

        } catch (\Exception $e) {
            Log::error('Payment Error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Payment failed: ' . $e->getMessage()
            ], 400);
        }
    }

  private function recordPayment($paymentIntent, $course, $user)
{
    // Calculate commissions
    $adminCommission = $course->price * 0.2; // 20% admin fee
    $teacherEarning = $course->price - $adminCommission;

    // Create payment record
    Payment::create([
        'course_id' => $course->id,
        'student_id' => $user->id,
        'teacher_id' => $course->teacher_id,
        'amount' => $course->price,
        'admin_commission' => $adminCommission,
        'teacher_earning' => $teacherEarning,
        'stripe_payment_id' => $paymentIntent->id
    ]);

    // Create/update enrollment
    Enrollment::updateOrCreate(
        ['course_id' => $course->id, 'student_id' => $user->id],
        [
            'teacher_id' => $course->teacher_id,
            'amount_paid' => $course->price,
            'payment_status' => 'completed',
            'progress' => 0
        ]
    );
}



}

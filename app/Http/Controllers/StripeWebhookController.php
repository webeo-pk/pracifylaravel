<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Webhook;
use App\Models\Payment;
use App\Models\Enrollment;
use App\Models\Course;

class StripeWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $event = Webhook::constructEvent(
                $request->getContent(),
                $request->header('Stripe-Signature'),
                config('services.stripe.webhook_secret')
            );
        } catch (\Exception $e) {
            Log::error('Stripe webhook error: '.$e->getMessage());
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        if ($event->type === 'payment_intent.succeeded') {
            return $this->handlePaymentSucceeded($event->data->object);
        }

        return response()->json(['status' => 'unhandled_event']);
    }

    protected function handlePaymentSucceeded($paymentIntent)
    {
        try {
            $metadata = $paymentIntent->metadata;

            // Validate required metadata
            if (!isset($metadata['course_id']) || !isset($metadata['student_id'])) {
                Log::error('Missing metadata in Stripe payment', [
                    'payment_id' => $paymentIntent->id,
                    'metadata' => (array)$metadata
                ]);
                return response()->json(['error' => 'Missing required metadata'], 400);
            }

            // Get the course price from database instead of relying on client input
            $course = Course::findOrFail($metadata['course_id']);

            // Calculate commission server-side (70% teacher, 30% admin)
            $totalAmount = $paymentIntent->amount_received / 100;
            $teacherEarning = $totalAmount * 0.7;
            $adminCommission = $totalAmount * 0.3;

            // Create payment record
            $payment = Payment::create([
                'stripe_payment_id' => $paymentIntent->id,
                'course_id' => $metadata['course_id'],
                'student_id' => $metadata['student_id'],
                'teacher_id' => $course->teacher_id,
                'total_amount' => $totalAmount,
                'teacher_earning' => $teacherEarning,
                'admin_commission' => $adminCommission,
                'payment_method' => 'stripe',
                'status' => 'completed',
                'currency' => strtoupper($paymentIntent->currency),
                'metadata' => json_encode((array)$metadata)
            ]);

            // Create enrollment
            Enrollment::firstOrCreate([
                'course_id' => $metadata['course_id'],
                'student_id' => $metadata['student_id']
            ], [
                'payment_id' => $payment->id,
                'amount_paid' => $totalAmount
            ]);

            return response()->json(['status' => 'success']);

        } catch (\Exception $e) {
            Log::error('Payment processing failed: '.$e->getMessage(), [
                'payment_id' => $paymentIntent->id ?? 'unknown',
                'exception' => $e->getTraceAsString()
            ]);
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }
}

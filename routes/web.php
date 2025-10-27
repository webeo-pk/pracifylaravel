<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\{
    RegisterController,
    LoginController,
    SocialLoginController,
    ForgotPasswordController,
    ResetPasswordController
};
use App\Http\Controllers\{
    AdminController,
    StudentController,
    CourseController,
    TeacherController,
    StripeWebhookController,
    CheckoutController
};
use App\Http\Controllers\Student\{
    DashboardController,
    ProfileController,
    CertificateController
};

// Home Route
Route::get('/', function () {
    return view('index');
})->name('index');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::controller(RegisterController::class)->group(function () {
        Route::get('/register', 'showRegistrationForm')->name('register');
        Route::post('/register', 'register');
    });

    Route::controller(LoginController::class)->group(function () {
        Route::get('/login', 'showLoginForm')->name('login');
        Route::post('/login', 'login');
    });

    Route::controller(SocialLoginController::class)->group(function () {
        Route::get('/login/google', 'redirectToGoogle')->name('login.google');
        Route::get('/login/google/callback', 'handleGoogleCallback');
        Route::get('/login/facebook', 'redirectToFacebook')->name('login.facebook');
        Route::get('/login/facebook/callback', 'handleFacebookCallback');
    });

    Route::controller(ForgotPasswordController::class)->group(function () {
        Route::get('forgot-password', 'showLinkRequestForm')->name('password.request');
        Route::post('forgot-password', 'sendResetLinkEmail')->name('password.email');
    });

    Route::controller(ResetPasswordController::class)->group(function () {
        Route::get('reset-password/{token}', 'showResetForm')->name('password.reset');
        Route::post('reset-password', 'reset')->name('password.update');
    });
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Checkout Routes (Moved outside teacher group)

  Route::middleware('auth')->group(function () {
    Route::get('/checkout/{course}', [CheckoutController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/process', [CheckoutController::class, 'processPayment'])->name('checkout.process');
});
    // Admin Dashboard Routes
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::controller(AdminController::class)->group(function () {
            Route::get('/dashboard', 'dashboard')->name('dashboard');
            Route::get('/users', 'users')->name('users');
            Route::delete('/users/{user}', 'deleteUser')->name('deleteUser');
            Route::get('/courses', 'courses')->name('courses');
            Route::post('/courses/{course}/approve', 'approveCourse')->name('approveCourse');
            Route::post('/courses/{course}/reject', 'rejectCourse')->name('rejectCourse');
            Route::get('/posts', 'posts')->name('posts');
            Route::delete('/posts/{post}', 'deletePost')->name('deletePost');
            Route::get('/withdrawals', 'withdrawals')->name('withdrawals');
            Route::put('/withdrawals/{withdrawal}', 'updateWithdrawal')->name('updateWithdrawal');
            Route::get('/reports', 'reports')->name('reports');
            Route::get('/certifications', 'certifications')->name('certifications');
            Route::get('/library', 'library')->name('library');
        });
    });

    // Course Routes
    Route::controller(CourseController::class)->group(function () {
        Route::get('/home_courses', 'index')->name('home_courses');
        Route::post('/enroll/{course}', 'enroll')->name('enroll.course');
    });

    // Student Routes
    Route::prefix('student')->middleware('student')->name('student.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/mycourses', [DashboardController::class, 'myCourses'])->name('mycourses');
        Route::get('/assignments', [DashboardController::class, 'assignments'])->name('assignments');
        Route::get('/certificates', [DashboardController::class, 'certificates'])->name('certificates');
        Route::get('/discussions', [DashboardController::class, 'discussions'])->name('discussions');
        Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/certificates/{certificate}/download', [CertificateController::class, 'download'])->name('certificates.download');
    });

    // Teacher Routes
    Route::prefix('teacher')->middleware('teacher')->name('teacher.')->group(function () {
        Route::controller(TeacherController::class)->group(function () {
            Route::get('/dashboard', 'dashboard')->name('dashboard');
            Route::get('/profile', 'profile')->name('profile');
            Route::post('/profile/update', 'updateProfile')->name('updateProfile');
            Route::post('/profile/remove-avatar', 'removeAvatar')->name('removeAvatar');
            Route::get('/courses/create', 'createCourse')->name('create_course');
            Route::post('/courses/store', 'storeCourse')->name('storeCourse');
            Route::get('/my-courses', 'myCourses')->name('my_courses');
            Route::get('/course/edit/{id}', 'editCourse')->name('editCourse');
            Route::put('/course/update/{id}', 'updateCourse')->name('updateCourse');
            Route::delete('/course/{id}', 'deleteCourse')->name('deleteCourse');
            Route::get('/earnings', 'earnings')->name('earnings');
            Route::get('/withdrawals', 'withdrawals')->name('withdrawals');
            Route::post('/withdrawals/request', 'requestWithdrawal')->name('requestWithdrawal');
        });
    });

    // Stripe Webhook (Should be outside any group)
    Route::post('stripe/webhook', [StripeWebhookController::class, 'handleWebhook'])->name('stripe.webhook');
});

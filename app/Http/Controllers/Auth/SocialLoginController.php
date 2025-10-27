<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialLoginController extends Controller
{
    // Google Login
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $socialUser = Socialite::driver('google')->user();

            $user = User::updateOrCreate(
                ['email' => $socialUser->email],
                [
                    'first_name' => $socialUser->user['given_name'],
                    'last_name' => $socialUser->user['family_name'],
                    'provider_id' => $socialUser->id,
                    'provider' => 'google',
                    'password' => bcrypt(Str::random(24))
                ]
            );

            Auth::login($user);
            return $this->redirectToDashboard();

        } catch (\Exception $e) {
            return redirect('/login')->withErrors(['error' => 'Google login failed']);
        }
    }

    // Facebook Login
    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback()
    {
        try {
            $socialUser = Socialite::driver('facebook')->user();

            $user = User::updateOrCreate(
                ['email' => $socialUser->email],
                [
                    'first_name' => $socialUser->name,
                    'provider_id' => $socialUser->id,
                    'provider' => 'facebook',
                    'password' => bcrypt(Str::random(24))
                ]
            );

            Auth::login($user);
            return $this->redirectToDashboard();

        } catch (\Exception $e) {
            return redirect('/login')->withErrors(['error' => 'Facebook login failed']);
        }
    }

    private function redirectToDashboard()
    {
        $role = Auth::user()->role;
        return match ($role) {
            'student' => redirect('/student/dashboard'),
            'teacher' => redirect('/teacher/dashboard'),
            'admin' => redirect('/admin/dashboard'),
            'company' => redirect('/company/dashboard'),
            default => redirect('/home'),
        };
    }
}

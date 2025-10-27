<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Show the login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Validate credentials
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt to log in
        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            // Redirect based on user role
            return $this->redirectBasedOnRole(Auth::user()->role);
        }

        // Handle failed login
        return back()->withErrors([
            'email' => 'Invalid credentials',
        ])->onlyInput('email');
    }

    /**
     * Redirect the user based on their role.
     *
     * @param  string  $role
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function redirectBasedOnRole($role)
    {

    switch ($role) {
        case 'student':
            return redirect()->intended(route('student.dashboard'));
        case 'teacher':
            return redirect()->intended(route('teacher.dashboard'));
        case 'admin':
            return redirect()->intended(route('admin.dashboard'));
        case 'company':
            return redirect()->intended(route('organization.dashboard'));
        default:
            return redirect('/login')->with('error', 'Invalid role');
    }
}

    /**
     * Log the user out.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}

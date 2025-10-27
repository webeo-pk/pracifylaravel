<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureTeacherRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if the authenticated user is a teacher
        if (Auth::check() && Auth::user()->role === 'teacher') {
            return $next($request);
        }

        // Redirect non-teachers to the home page
        return redirect()->route('home')->with('error', 'You do not have access to this page.');
    }
}

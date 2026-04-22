<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ApplicantRule
{
    /**
     * Handle an incoming request.
     * Allows access for admin, HR, and applicant users.
     * Redirects unauthenticated or unauthorized users.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Admin has full access to everything
        if ($user->type === 'admin') {
            return $next($request);
        }

        // HR and applicant users can access applicant-related pages
        if (in_array($user->type, ['HR', 'applicant'])) {
            return $next($request);
        }

        return redirect()->route("dashboard")
            ->with('error', 'You do not have permission to access this page.');
    }
}

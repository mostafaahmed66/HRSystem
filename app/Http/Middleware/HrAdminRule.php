<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class HrAdminRule
{
    /**
     * Handle an incoming request.
     * Allows access only for admin and HR users.
     * Redirects applicants or unauthenticated users.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Admin and HR have access to manage the system
        if (in_array($user->type, ['admin', 'HR'])) {
            return $next($request);
        }

        // Applicants should be redirected to the job board instead of the dashboard
        if ($user->type === 'applicant') {
            return redirect()->route('job_board.index')
                ->with('error', 'You do not have permission to access the HR panel.');
        }

        return redirect()->route('dashboard')
            ->with('error', 'You do not have permission to access this page.');
    }
}

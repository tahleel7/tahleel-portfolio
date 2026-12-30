<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $configuredPassword = (string) config('admin.password', '');

        // Fail closed if ADMIN_PASSWORD is not configured in .env
        if ($configuredPassword === '') {
            return redirect()
                ->route('admin.login')
                ->withErrors(['password' => 'Admin access is locked: please set ADMIN_PASSWORD in the server .env file.']);
        }

        // Strict boolean check (never compares null === null)
        if ($request->session()->get('admin_authenticated') !== true) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()
                ->guest(route('admin.login'))
                ->with('info', 'Please sign in to access the admin dashboard.');
        }

        return $next($request);
    }
}

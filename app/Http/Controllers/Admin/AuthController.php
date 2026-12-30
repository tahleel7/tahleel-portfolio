<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLoginForm(Request $request)
    {
        if (
            (string) config('admin.password', '') !== '' &&
            $request->session()->get('admin_authenticated') === true
        ) {
            return redirect()->route('admin.projects.index');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ], [
            'password.required' => 'Please enter the admin password.',
        ]);

        $configuredPassword = (string) config('admin.password', '');

        if ($configuredPassword === '') {
            return back()->withErrors([
                'password' => 'Admin login is disabled because ADMIN_PASSWORD is not configured in .env.',
            ]);
        }

        $throttleKey = 'admin-login:' . Str::lower($request->ip() ?? 'unknown');

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'password' => "Too many failed attempts. Please try again in {$seconds} seconds.",
            ]);
        }

        if (!hash_equals($configuredPassword, $request->input('password'))) {
            RateLimiter::hit($throttleKey, 60);

            return back()->withErrors([
                'password' => 'Incorrect password. Please try again.',
            ]);
        }

        RateLimiter::clear($throttleKey);

        $request->session()->regenerate();
        $request->session()->put('admin_authenticated', true);

        return redirect()
            ->intended(route('admin.projects.index'))
            ->with('success', 'Welcome back! You are now signed in.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_authenticated');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'You have been signed out successfully.');
    }
}

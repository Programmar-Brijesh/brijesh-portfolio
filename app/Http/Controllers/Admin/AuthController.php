<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminLoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Display the admin login view.
     */
    public function showLoginForm(): Response|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return response()
            ->view('admin.auth.login')
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function login(AdminLoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        return redirect()->intended(route('admin.dashboard'))
            ->with('status', 'Welcome back, ' . Auth::user()->name . '!');
    }

    /**
     * Destroy an authenticated session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('status', 'You have been securely logged out.');
    }
}


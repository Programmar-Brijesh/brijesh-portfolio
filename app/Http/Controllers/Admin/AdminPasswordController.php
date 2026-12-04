<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ChangeAdminPasswordRequest;
use App\Http\Requests\Admin\ForgotPasswordRequest;
use App\Http\Requests\Admin\ResetAdminPasswordRequest;
use App\Services\PasswordResetService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminPasswordController extends Controller
{
    /**
     * Display the logged-in admin's change password form.
     */
    public function showChangePasswordForm(): View
    {
        return view('admin.auth.change-password', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Update the logged-in admin's password.
     */
    public function updatePassword(ChangeAdminPasswordRequest $request): RedirectResponse|JsonResponse
    {
        $user = Auth::user();

        DB::transaction(function () use ($user, $request) {
            $user->password = Hash::make($request->new_password);
            $user->setRememberToken(Str::random(60));
            $user->save();
        });

        // Ensure user session remains active and secure
        Auth::setUser($user->fresh());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Your password has been changed successfully.',
            ]);
        }

        return redirect()
            ->route('admin.password.change')
            ->with('status', 'Your password has been changed successfully.');
    }

    /**
     * Display the forgot password request form for logged-out admins.
     */
    public function showForgotPasswordForm(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.forgot-password');
    }

    /**
     * Send a password reset link email with strict email enumeration protection.
     */
    public function sendResetLinkEmail(ForgotPasswordRequest $request, PasswordResetService $resetService): RedirectResponse|JsonResponse
    {
        // Execute reset link generation (silent if no matching admin account exists)
        $resetService->sendResetLink($request->email);

        $genericMessage = 'If an account exists for this email address, a password reset link will be sent.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $genericMessage,
            ]);
        }

        return back()->with('status', $genericMessage);
    }

    /**
     * Display the password reset form when a link is clicked.
     */
    public function showResetPasswordForm(Request $request, string $token, PasswordResetService $resetService): View|RedirectResponse
    {
        $validation = $resetService->validateToken($token, $request->query('email'));

        if ($validation['status'] === 'expired') {
            return view('admin.auth.reset-password-expired', [
                'status' => 'expired',
                'message' => 'This password reset link has expired. Please request a new password reset link.',
            ]);
        }

        if (!$validation['valid']) {
            return view('admin.auth.reset-password-expired', [
                'status' => 'invalid',
                'message' => 'This password reset link is invalid or has already been used. Please request a new link.',
            ]);
        }

        return view('admin.auth.reset-password', [
            'token' => $token,
            'email' => $validation['email'] ?? $request->query('email'),
        ]);
    }

    /**
     * Reset the admin password via a validated reset token.
     */
    public function resetPassword(ResetAdminPasswordRequest $request, PasswordResetService $resetService): RedirectResponse|JsonResponse
    {
        $success = $resetService->resetPassword(
            $request->token,
            $request->email,
            $request->password
        );

        if (!$success) {
            $errorMessage = 'This password reset link has expired or has already been used. Please request a new link.';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage,
                    'errors' => [
                        'password' => [$errorMessage],
                    ],
                ], 422);
            }

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['password' => $errorMessage]);
        }

        $successMessage = 'Your password has been successfully reset. Please log in with your new password.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
                'redirect' => route('admin.login'),
            ]);
        }

        return redirect()
            ->route('admin.login')
            ->with('status', $successMessage);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MailSettingUpdateRequest;
use App\Services\MailConfigurationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MailSettingController extends Controller
{
    /**
     * Display the SMTP and email settings administration page.
     */
    public function edit(MailConfigurationService $mailService): View
    {
        $mailSetting = $mailService->getSettings();

        return view('admin.mail-settings.edit', compact('mailSetting'));
    }

    /**
     * Persist updated SMTP and email settings to the database.
     */
    public function update(
        MailSettingUpdateRequest $request,
        MailConfigurationService $mailService
    ): RedirectResponse|JsonResponse {
        $mailSetting = $mailService->updateSettings($request->validated());

        cache()->flush();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Mail configuration updated and applied successfully.',
                'settings' => $mailSetting,
            ]);
        }

        return redirect()->route('admin.mail-settings.edit')
            ->with('status', 'Mail configuration updated and applied successfully.')
            ->with('success', 'Mail configuration updated and applied successfully.');
    }

    /**
     * Execute an SMTP delivery test.
     * Supports testing unsaved form values as well as currently saved settings.
     */
    public function test(
        Request $request,
        MailConfigurationService $mailService
    ): JsonResponse|RedirectResponse {
        $validated = $request->validate([
            'test_recipient' => ['required', 'email'],
            'test_unsaved' => ['nullable', 'boolean'],
            'mail_mailer' => ['nullable', 'string', 'in:smtp,sendmail,log,array'],
            'mail_host' => ['nullable', 'string', 'max:255'],
            'mail_port' => ['nullable', 'integer', 'between:1,65535'],
            'mail_encryption' => ['nullable', 'string', 'in:tls,ssl,none'],
            'mail_username' => ['nullable', 'string', 'max:255'],
            'mail_password' => ['nullable', 'string', 'max:500'],
            'mail_from_address' => ['nullable', 'email', 'max:255'],
            'mail_from_name' => ['nullable', 'string', 'max:255'],
        ], [
            'test_recipient.required' => 'Please enter an email address to receive the test message.',
            'test_recipient.email' => 'Please enter a valid recipient email address.',
        ]);

        $recipient = $validated['test_recipient'];
        $customConfig = null;

        if ($request->boolean('test_unsaved')) {
            $customConfig = [
                'mail_mailer' => $validated['mail_mailer'] ?? 'smtp',
                'mail_host' => $validated['mail_host'] ?? null,
                'mail_port' => isset($validated['mail_port']) ? (int) $validated['mail_port'] : 587,
                'mail_encryption' => $validated['mail_encryption'] ?? null,
                'mail_username' => $validated['mail_username'] ?? null,
                'mail_from_address' => $validated['mail_from_address'] ?? null,
                'mail_from_name' => $validated['mail_from_name'] ?? null,
            ];

            // If a new password is typed in the form, use it; otherwise fallback to existing saved password
            if (! empty($validated['mail_password'])) {
                $customConfig['mail_password'] = $validated['mail_password'];
            }
        }

        $result = $mailService->sendTestEmail($recipient, $customConfig);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($result, $result['success'] ? 200 : 422);
        }

        if ($result['success']) {
            return redirect()->route('admin.mail-settings.edit')
                ->with('status', $result['message'])
                ->with('success', $result['message']);
        }

        return redirect()->route('admin.mail-settings.edit')
            ->withInput()
            ->with('error', $result['message']);
    }
}


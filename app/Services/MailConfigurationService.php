<?php

namespace App\Services;

use App\Mail\AdminContactNotificationMail;
use App\Mail\SmtpTestMail;
use App\Mail\VisitorContactConfirmationMail;
use App\Models\ContactMessage;
use App\Models\MailSetting;
use Illuminate\Contracts\Mail\Mailer;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Throwable;

class MailConfigurationService
{
    /**
     * Retrieve the singleton MailSetting record.
     */
    public function getSettings(): MailSetting
    {
        return MailSetting::getSingleton();
    }

    /**
     * Update mail settings from admin input.
     * Preserves existing encrypted password if the input is left blank.
     *
     * @param array<string, mixed> $data
     * @return MailSetting
     */
    public function updateSettings(array $data): MailSetting
    {
        $setting = $this->getSettings();

        $updateData = [
            'mail_mailer' => $data['mail_mailer'] ?? 'smtp',
            'mail_host' => $data['mail_host'] ?? null,
            'mail_port' => isset($data['mail_port']) ? (int) $data['mail_port'] : 587,
            'mail_encryption' => ! empty($data['mail_encryption']) && $data['mail_encryption'] !== 'none'
                ? strtolower((string) $data['mail_encryption'])
                : null,
            'mail_username' => $data['mail_username'] ?? null,
            'mail_from_address' => $data['mail_from_address'] ?? null,
            'mail_from_name' => $data['mail_from_name'] ?? null,
            'admin_notification_email' => $data['admin_notification_email'] ?? null,
            'admin_notifications_enabled' => ! empty($data['admin_notifications_enabled']),
            'visitor_confirmation_enabled' => ! empty($data['visitor_confirmation_enabled']),
        ];

        // Only update password if a non-empty string is provided
        if (isset($data['mail_password']) && trim((string) $data['mail_password']) !== '') {
            $updateData['mail_password'] = trim((string) $data['mail_password']);
        }

        $setting->update($updateData);

        // Apply newly updated configuration to runtime
        $this->applyGlobalConfiguration($setting);

        return $setting;
    }

    /**
     * Build an array config for Symfony / Laravel MailManager.
     *
     * @param MailSetting|null $settings
     * @param array<string, mixed> $override
     * @return array<string, mixed>
     */
    public function buildTransportConfig(?MailSetting $settings = null, array $override = []): array
    {
        $settings = $settings ?? $this->getSettings();

        $mailer = $override['mail_mailer'] ?? $settings->mail_mailer ?? 'smtp';
        $host = $override['mail_host'] ?? $settings->mail_host ?? '127.0.0.1';
        $port = (int) ($override['mail_port'] ?? $settings->mail_port ?? 587);
        $encryption = array_key_exists('mail_encryption', $override)
            ? $override['mail_encryption']
            : $settings->mail_encryption;

        if ($encryption === 'none' || empty($encryption)) {
            $encryption = null;
        } else {
            $encryption = strtolower((string) $encryption);
        }

        $username = array_key_exists('mail_username', $override)
            ? $override['mail_username']
            : $settings->mail_username;

        // Determine password: if passed in override, use it; otherwise decrypt from settings
        if (array_key_exists('mail_password', $override) && ! empty($override['mail_password'])) {
            $password = $override['mail_password'];
        } else {
            $password = $settings->getDecryptedPassword();
        }

        return [
            'transport' => $mailer,
            'host' => $host,
            'port' => $port,
            'encryption' => $encryption,
            'username' => $username,
            'password' => $password,
            'timeout' => 15,
        ];
    }

    /**
     * Build an isolated Mailer instance with custom transport config.
     *
     * @param array<string, mixed> $transportConfig
     * @return Mailer
     */
    public function createMailer(array $transportConfig): Mailer
    {
        return app('mail.manager')->build($transportConfig);
    }

    /**
     * Apply database mail configuration to Laravel's runtime config and purge mailer caches.
     */
    public function applyGlobalConfiguration(?MailSetting $settings = null): void
    {
        try {
            if (! Schema::hasTable('mail_settings')) {
                return;
            }

            $settings = $settings ?? $this->getSettings();

            $mailer = $settings->mail_mailer ?: 'smtp';
            $encryption = $settings->mail_encryption === 'none' ? null : $settings->mail_encryption;
            $password = $settings->getDecryptedPassword();

            config([
                'mail.default' => $mailer,
                'mail.mailers.smtp.host' => $settings->mail_host,
                'mail.mailers.smtp.port' => $settings->mail_port,
                'mail.mailers.smtp.encryption' => $encryption,
                'mail.mailers.smtp.username' => $settings->mail_username,
                'mail.mailers.smtp.password' => $password,
                'mail.from.address' => $settings->mail_from_address ?: config('mail.from.address'),
                'mail.from.name' => $settings->mail_from_name ?: config('mail.from.name'),
                'mail.admin_recipient' => $settings->admin_notification_email ?: config('mail.admin_recipient'),
            ]);

            // Purge the cached mailer instance so the next Mail::send() uses updated configuration
            if (app()->bound('mail.manager')) {
                app('mail.manager')->purge('smtp');
            }
        } catch (Throwable $e) {
            Log::warning('Failed to apply database mail configuration: ' . $e->getMessage());
        }
    }

    /**
     * Send a test diagnostic email.
     * Supports testing unsaved configuration overrides without altering database state.
     *
     * @param string $recipient
     * @param array<string, mixed>|null $customConfig
     * @return array{success: bool, message: string, error: ?string}
     */
    public function sendTestEmail(string $recipient, ?array $customConfig = null): array
    {
        $settings = $this->getSettings();
        $isTestingCustom = ! empty($customConfig);

        $fromAddress = $customConfig['mail_from_address']
            ?? $settings->mail_from_address
            ?? config('mail.from.address', 'admin@programmerbrijesh.com');
        $fromName = $customConfig['mail_from_name']
            ?? $settings->mail_from_name
            ?? config('mail.from.name', 'Programmer Brijesh');

        $transportConfig = $this->buildTransportConfig($settings, $customConfig ?? []);

        $diagnosticDetails = [
            'mailer' => $transportConfig['transport'] ?? 'smtp',
            'host' => $transportConfig['host'] ?? '127.0.0.1',
            'port' => $transportConfig['port'] ?? 587,
            'encryption' => $transportConfig['encryption'] ?? 'None',
            'username' => ! empty($transportConfig['username']) ? $transportConfig['username'] : '(not configured)',
            'from_address' => $fromAddress,
            'from_name' => $fromName,
            'recipient' => $recipient,
        ];

        try {
            // Build isolated test mailer to test the specific credentials without polluting global state
            $testMailer = $this->createMailer($transportConfig);

            $mailable = (new SmtpTestMail($recipient, $diagnosticDetails))
                ->from($fromAddress, $fromName);

            $testMailer->to($recipient)->send($mailable);

            // Record test status on singleton if testing saved configuration
            if (! $isTestingCustom) {
                $settings->update([
                    'last_tested_at' => now(),
                    'last_test_status' => 'success',
                    'last_test_error' => null,
                ]);
            }

            return [
                'success' => true,
                'message' => 'Diagnostic test email successfully delivered to ' . $recipient,
                'error' => null,
            ];
        } catch (Throwable $e) {
            $errorMessage = $e->getMessage();

            Log::error('SMTP Test email failed: ' . $errorMessage, [
                'recipient' => $recipient,
                'host' => $transportConfig['host'] ?? null,
                'port' => $transportConfig['port'] ?? null,
            ]);

            if (! $isTestingCustom) {
                $settings->update([
                    'last_tested_at' => now(),
                    'last_test_status' => 'failed',
                    'last_test_error' => $errorMessage,
                ]);
            }

            return [
                'success' => false,
                'message' => 'Failed to deliver test email: ' . $errorMessage,
                'error' => $errorMessage,
            ];
        }
    }

    /**
     * Send contact notification emails for a newly received ContactMessage.
     * Sends both Admin Notification and Visitor Confirmation (if enabled).
     * Delivery failures are caught and logged safely without failing the request.
     *
     * @param ContactMessage $message
     * @return array{admin: bool, visitor: bool}
     */
    public function sendContactNotifications(ContactMessage $message): array
    {
        $status = [
            'admin' => false,
            'visitor' => false,
        ];

        try {
            $this->applyGlobalConfiguration();
            $settings = $this->getSettings();
        } catch (Throwable $e) {
            Log::warning('Could not load mail settings for notifications: ' . $e->getMessage());
            $settings = null;
        }

        $notifyAdmin = $settings ? $settings->admin_notifications_enabled : true;
        $notifyVisitor = $settings ? $settings->visitor_confirmation_enabled : true;

        // 1. Admin Notification
        if ($notifyAdmin) {
            try {
                $adminRecipient = $settings?->admin_notification_email
                    ?: (config('mail.admin_recipient') ?: config('mail.from.address'));

                if (! empty($adminRecipient)) {
                    Mail::to($adminRecipient)->send(new AdminContactNotificationMail($message));
                    $status['admin'] = true;
                }
            } catch (Throwable $e) {
                Log::warning('Admin contact notification delivery failed: ' . $e->getMessage(), [
                    'contact_id' => $message->id,
                ]);
            }
        }

        // 2. Visitor Confirmation
        if ($notifyVisitor && ! empty($message->email) && filter_var($message->email, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($message->email)->send(new VisitorContactConfirmationMail($message));
                $status['visitor'] = true;
            } catch (Throwable $e) {
                Log::warning('Visitor contact confirmation delivery failed: ' . $e->getMessage(), [
                    'contact_id' => $message->id,
                ]);
            }
        }

        return $status;
    }
}


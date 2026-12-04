<?php

namespace App\Services;

use App\Mail\AdminPasswordResetMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordResetService
{
    /**
     * Token expiration window in minutes.
     */
    public const TOKEN_EXPIRY_MINUTES = 5;

    public function __construct(
        protected MailConfigurationService $mailConfigService
    ) {}

    /**
     * Generate a secure reset token, hash it for storage, and send the branded reset email.
     *
     * @param string $email
     * @return bool True if reset email was sent, false if no matching admin account exists
     */
    public function sendResetLink(string $email): bool
    {
        $admin = User::where('email', $email)
            ->where('is_admin', true)
            ->first();

        if (!$admin) {
            return false;
        }

        // Invalidate any existing active tokens for this admin
        DB::table('password_reset_tokens')
            ->where('email', $email)
            ->delete();

        // Generate cryptographically secure random token (64 hex characters)
        $plainToken = Str::random(64);
        $hashedToken = hash('sha256', $plainToken);

        // Store only the hashed token in database
        DB::table('password_reset_tokens')->insert([
            'email' => $admin->email,
            'token' => $hashedToken,
            'created_at' => now(),
        ]);

        // Construct reset URL using trusted application URL from Laravel configuration
        $baseUrl = rtrim((string) config('app.url', url('/')), '/');
        $resetUrl = $baseUrl . '/admin/reset-password/' . $plainToken . '?email=' . urlencode($admin->email);

        // Ensure database-driven SMTP settings are actively applied
        $this->mailConfigService->applyGlobalConfiguration();

        Mail::to($admin->email)->send(
            new AdminPasswordResetMail($resetUrl, $admin->email, self::TOKEN_EXPIRY_MINUTES)
        );

        return true;
    }

    /**
     * Validate a plain token against its cryptographic hash and 5-minute expiration.
     *
     * @param string $plainToken
     * @param string|null $email
     * @return array{valid: bool, status: string, email: ?string, user: ?User}
     */
    public function validateToken(string $plainToken, ?string $email = null): array
    {
        if (empty($plainToken)) {
            return ['valid' => false, 'status' => 'invalid', 'email' => null, 'user' => null];
        }

        $hashedToken = hash('sha256', $plainToken);

        $query = DB::table('password_reset_tokens')->where('token', $hashedToken);
        if (!empty($email)) {
            $query->where('email', $email);
        }

        $record = $query->first();

        if (!$record) {
            return ['valid' => false, 'status' => 'invalid', 'email' => $email, 'user' => null];
        }

        // Check 5-minute expiration
        $createdAt = Carbon::parse($record->created_at);
        if ($createdAt->addMinutes(self::TOKEN_EXPIRY_MINUTES)->isPast()) {
            // Delete expired token immediately
            DB::table('password_reset_tokens')->where('token', $hashedToken)->delete();

            return ['valid' => false, 'status' => 'expired', 'email' => $record->email, 'user' => null];
        }

        // Verify associated admin account
        $admin = User::where('email', $record->email)
            ->where('is_admin', true)
            ->first();

        if (!$admin) {
            return ['valid' => false, 'status' => 'invalid', 'email' => $record->email, 'user' => null];
        }

        return ['valid' => true, 'status' => 'valid', 'email' => $record->email, 'user' => $admin];
    }

    /**
     * Execute password reset inside a database transaction.
     *
     * @param string $plainToken
     * @param string $email
     * @param string $newPassword
     * @return bool
     */
    public function resetPassword(string $plainToken, string $email, string $newPassword): bool
    {
        return DB::transaction(function () use ($plainToken, $email, $newPassword) {
            $validation = $this->validateToken($plainToken, $email);

            if (!$validation['valid'] || !$validation['user']) {
                return false;
            }

            /** @var User $admin */
            $admin = $validation['user'];

            // Update user password and cycle remember token
            $admin->password = Hash::make($newPassword);
            $admin->setRememberToken(Str::random(60));
            $admin->save();

            // Invalidate all tokens for this email immediately
            DB::table('password_reset_tokens')
                ->where('email', $admin->email)
                ->delete();

            return true;
        });
    }
}

<?php

namespace App\Models;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Throwable;

class MailSetting extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'mail_settings';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'is_singleton',
        'mail_mailer',
        'mail_host',
        'mail_port',
        'mail_encryption',
        'mail_username',
        'mail_password',
        'mail_from_address',
        'mail_from_name',
        'admin_notification_email',
        'admin_notifications_enabled',
        'visitor_confirmation_enabled',
        'last_tested_at',
        'last_test_status',
        'last_test_error',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'mail_password',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_singleton' => 'boolean',
            'mail_port' => 'integer',
            'admin_notifications_enabled' => 'boolean',
            'visitor_confirmation_enabled' => 'boolean',
            'last_tested_at' => 'datetime',
        ];
    }

    /**
     * Set the SMTP password encrypted using Laravel's Crypt service.
     */
    public function setMailPasswordAttribute(?string $value): void
    {
        if ($value === null || $value === '') {
            $this->attributes['mail_password'] = null;
        } else {
            $this->attributes['mail_password'] = Crypt::encryptString($value);
        }
    }

    /**
     * Decrypt the stored SMTP password safely.
     */
    public function getDecryptedPassword(): ?string
    {
        if (empty($this->attributes['mail_password'])) {
            return null;
        }

        try {
            return Crypt::decryptString($this->attributes['mail_password']);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Determine if an SMTP password is currently stored.
     */
    public function getHasPasswordAttribute(): bool
    {
        return ! empty($this->attributes['mail_password']);
    }

    /**
     * Retrieve or create the singleton MailSetting instance.
     * On first setup, imports existing Laravel mail configuration from .env / config.
     */
    public static function getSingleton(): self
    {
        $existing = static::where('is_singleton', true)->first();

        if ($existing) {
            return $existing;
        }

        // Initial Configuration Import from environment / config defaults
        $defaultMailer = config('mail.default') ?: env('MAIL_MAILER', 'smtp');
        $defaultHost = config('mail.mailers.smtp.host') ?: env('MAIL_HOST', 'smtp.gmail.com');
        $defaultPort = config('mail.mailers.smtp.port') ?: env('MAIL_PORT', 587);
        $defaultEncryption = config('mail.mailers.smtp.encryption') ?: env('MAIL_ENCRYPTION', 'tls');
        $defaultUsername = config('mail.mailers.smtp.username') ?: env('MAIL_USERNAME');
        $defaultPassword = config('mail.mailers.smtp.password') ?: env('MAIL_PASSWORD');
        $defaultFromAddress = config('mail.from.address') ?: env('MAIL_FROM_ADDRESS', 'admin@programmerbrijesh.com');
        $defaultFromName = config('mail.from.name') ?: env('MAIL_FROM_NAME', 'Programmer Brijesh');

        $profile = Profile::first();
        $adminEmail = env('ADMIN_NOTIFICATION_EMAIL')
            ?: (env('ADMIN_EMAIL') ?: ($profile?->email ?: 'admin@programmerbrijesh.com'));

        $setting = new static();
        $setting->is_singleton = true;
        $setting->mail_mailer = $defaultMailer ?: 'smtp';
        $setting->mail_host = $defaultHost;
        $setting->mail_port = (int) ($defaultPort ?: 587);
        $setting->mail_encryption = $defaultEncryption;
        $setting->mail_username = $defaultUsername;
        if (! empty($defaultPassword)) {
            $setting->mail_password = $defaultPassword;
        }
        $setting->mail_from_address = $defaultFromAddress;
        $setting->mail_from_name = $defaultFromName;
        $setting->admin_notification_email = $adminEmail;
        $setting->admin_notifications_enabled = true;
        $setting->visitor_confirmation_enabled = true;
        $setting->save();

        return $setting;
    }
}


<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class MailSettingUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) ($this->user() && $this->user()->is_admin);
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'admin_notifications_enabled' => $this->boolean('admin_notifications_enabled'),
            'visitor_confirmation_enabled' => $this->boolean('visitor_confirmation_enabled'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'mail_mailer' => ['required', 'string', 'in:smtp,sendmail,log,array'],
            'mail_host' => ['nullable', 'string', 'max:255'],
            'mail_port' => ['nullable', 'integer', 'between:1,65535'],
            'mail_encryption' => ['nullable', 'string', 'in:tls,ssl,none'],
            'mail_username' => ['nullable', 'string', 'max:255'],
            'mail_password' => ['nullable', 'string', 'max:500'],
            'mail_from_address' => ['required', 'email', 'max:255'],
            'mail_from_name' => ['required', 'string', 'max:255'],
            'admin_notification_email' => ['nullable', 'email', 'max:255'],
            'admin_notifications_enabled' => ['boolean'],
            'visitor_confirmation_enabled' => ['boolean'],
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'mail_mailer.required' => 'The mail driver / mailer is required.',
            'mail_mailer.in' => 'The selected mail driver must be one of: SMTP, Sendmail, Log, or Array.',
            'mail_port.integer' => 'The port must be a valid port number.',
            'mail_port.between' => 'The port must be between 1 and 65535.',
            'mail_encryption.in' => 'Encryption must be TLS, SSL, or None.',
            'mail_from_address.required' => 'The sender email address is required.',
            'mail_from_address.email' => 'The sender email address must be a valid email format.',
            'mail_from_name.required' => 'The sender name is required.',
            'admin_notification_email.email' => 'The admin notification recipient must be a valid email format.',
        ];
    }
}


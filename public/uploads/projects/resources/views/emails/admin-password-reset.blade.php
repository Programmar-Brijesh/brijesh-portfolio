@extends('emails.layouts.master')

@section('title', 'Admin Password Reset Request | ' . $websiteName)
@section('badge', 'Security')
@section('preheader', 'Secure password reset request for your administrator account on ' . $websiteName)

@section('content')
<h2 style="margin: 0 0 16px 0; font-size: 20px; font-weight: 700; color: #0f172a; letter-spacing: -0.01em;">
    Password Reset Request
</h2>

<p style="margin: 0 0 16px 0; color: #334155; font-size: 15px; line-height: 1.6;">
    Hello Admin,
</p>

<p style="margin: 0 0 24px 0; color: #475569; font-size: 15px; line-height: 1.6;">
    We received a request to reset your administrator account password for <strong>{{ $websiteName }}</strong> (<em>{{ $adminEmail }}</em>).
</p>

<p style="margin: 0 0 28px 0; color: #475569; font-size: 15px; line-height: 1.6;">
    Click the button below to securely create a new password.
</p>

<!-- Action Button -->
<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom: 32px;">
    <tr>
        <td align="center">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                <tr>
                    <td align="center" style="border-radius: 8px; background: linear-gradient(135deg, #00d2ff 0%, #0051ff 100%);">
                        <a href="{{ $resetUrl }}" target="_blank" rel="noopener noreferrer" style="display: inline-block; padding: 14px 32px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 15px; font-weight: 700; color: #ffffff; text-decoration: none; border-radius: 8px; letter-spacing: 0.02em;">
                            Reset Password
                        </a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<!-- Security Information Box -->
<div style="background-color: #0d121d; border: 1px solid rgba(0, 210, 255, 0.25); border-radius: 8px; padding: 20px; margin-bottom: 28px;">
    <div style="font-size: 13px; font-weight: 700; color: #00d2ff; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 10px;">
        Important Security Notice
    </div>
    <ul style="margin: 0; padding-left: 20px; color: #94a3b8; font-size: 14px; line-height: 1.7;">
        <li>Expires in <strong>exactly {{ $expiresInMinutes }} minutes</strong>.</li>
        <li>Can only be used once.</li>
        <li>Becomes invalid after a successful password reset.</li>
    </ul>
</div>

<p style="margin: 0 0 24px 0; color: #64748b; font-size: 13.5px; line-height: 1.6;">
    If you did not request this change, you can safely ignore this email. Your current password will remain completely secure.
</p>

<p style="margin: 0 0 6px 0; color: #475569; font-size: 14px;">
    Regards,<br>
    <strong style="color: #0f172a;">{{ $websiteName }}</strong>
</p>

<!-- Fallback Plain URL -->
<div style="margin-top: 32px; padding-top: 20px; border-top: 1px solid #e2e8f0; font-size: 12px; color: #94a3b8; word-break: break-all;">
    If you are having trouble clicking the button, copy and paste this link into your web browser:<br>
    <a href="{{ $resetUrl }}" target="_blank" rel="noopener noreferrer" style="color: #0051ff; text-decoration: underline;">
        {{ $resetUrl }}
    </a>
</div>
@endsection


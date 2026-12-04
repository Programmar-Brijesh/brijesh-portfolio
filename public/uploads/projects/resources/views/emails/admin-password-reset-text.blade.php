ADMIN PASSWORD RESET REQUEST | {{ $websiteName }}
================================================================

Hello Admin,

We received a request to reset your administrator account password for {{ $websiteName }} ({{ $adminEmail }}).

Click the link below or copy and paste it into your browser to securely create a new password:

{{ $resetUrl }}

THIS PASSWORD RESET LINK:
- Expires in exactly {{ $expiresInMinutes }} minutes.
- Can only be used once.
- Becomes invalid after a successful password reset.

If you did not request this change, you can safely ignore this email.

Regards,
{{ $websiteName }}
{{ $websiteUrl }}


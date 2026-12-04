@extends('emails.layouts.master')

@section('title', 'We Received Your Message | ' . $websiteName)
@section('badge', 'Confirmation')
@section('preheader', 'Thank you for reaching out to ' . $websiteName . '. We have received your message.')

@section('content')
<h2 style="margin: 0 0 16px 0; font-size: 20px; font-weight: 700; color: #0f172a; letter-spacing: -0.01em;">
    Hello {{ $contactMessage->name }},
</h2>

<p style="margin: 0 0 16px 0; color: #334155; font-size: 15px; line-height: 1.65;">
    Thank you for reaching out and contacting <strong>{{ $websiteName }}</strong>.
</p>

<p style="margin: 0 0 16px 0; color: #334155; font-size: 15px; line-height: 1.65;">
    This email confirms that your message has been successfully received. I appreciate you taking the time to get in touch, and I will review your inquiry and get back to you as soon as possible.
</p>

<div style="margin: 28px 0 24px 0;">
    <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; margin-bottom: 10px;">
        Your Message Reference:
    </div>

    <!-- Message Reference Card -->
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 20px;">
        <tr>
            <td style="padding: 14px 18px; border-bottom: 1px solid #e2e8f0;">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td width="100" style="font-size: 13px; font-weight: 600; color: #64748b;">Subject</td>
                        <td style="font-size: 14px; font-weight: 600; color: #0f172a;">{{ $contactMessage->subject }}</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding: 14px 18px; border-bottom: 1px solid #e2e8f0;">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td width="100" style="font-size: 13px; font-weight: 600; color: #64748b;">Submitted On</td>
                        <td style="font-size: 14px; color: #334155;">{{ $contactMessage->created_at ? $contactMessage->created_at->format('M d, Y \a\t h:i A T') : now()->format('M d, Y \a\t h:i A T') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding: 16px 18px;">
                <div style="font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 6px;">Submitted Message</div>
                <div style="font-size: 14px; line-height: 1.6; color: #1e293b; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px 14px; white-space: pre-wrap; word-break: break-word;">
{{ $contactMessage->message }}
                </div>
            </td>
        </tr>
    </table>
</div>

<p style="margin: 24px 0 6px 0; color: #334155; font-size: 15px;">
    Regards,
</p>

<p style="margin: 0; font-size: 15px; font-weight: 700; color: #0f172a;">
    {{ $ownerName ?? 'Brijesh Verma' }}
</p>
<p style="margin: 2px 0 0 0; font-size: 13px; color: #64748b;">
    {{ $websiteName }} &bull; <a href="{{ $websiteUrl }}" target="_blank" style="color: #0047ff; text-decoration: none;">{{ $websiteUrl }}</a>
</p>
@endsection


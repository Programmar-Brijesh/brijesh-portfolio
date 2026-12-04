@extends('emails.layouts.master')

@section('title', 'New Contact Message Received | ' . $websiteName)
@section('badge', 'Inquiry')
@section('preheader', 'New contact inquiry from ' . $contactMessage->name . ': ' . $contactMessage->subject)

@section('content')
<h2 style="margin: 0 0 16px 0; font-size: 20px; font-weight: 700; color: #0f172a; letter-spacing: -0.01em;">
    New Contact Message Received
</h2>

<p style="margin: 0 0 24px 0; color: #475569; font-size: 15px; line-height: 1.6;">
    A new message has been submitted through the public contact form on <strong>{{ $websiteName }}</strong>. The details and message are outlined below:
</p>

<!-- Contacter Details Card -->
<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 24px;">
    <tr>
        <td style="padding: 16px 20px; border-bottom: 1px solid #e2e8f0;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                    <td width="120" style="font-size: 13px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em;">Sender Name</td>
                    <td style="font-size: 15px; font-weight: 700; color: #0f172a;">{{ $contactMessage->name }}</td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td style="padding: 16px 20px; border-bottom: 1px solid #e2e8f0;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                    <td width="120" style="font-size: 13px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em;">Email Address</td>
                    <td style="font-size: 15px; color: #0047ff; font-weight: 600;">
                        <a href="mailto:{{ $contactMessage->email }}" style="color: #0047ff; text-decoration: none;">{{ $contactMessage->email }}</a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td style="padding: 16px 20px; border-bottom: 1px solid #e2e8f0;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                    <td width="120" style="font-size: 13px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em;">Subject</td>
                    <td style="font-size: 15px; font-weight: 600; color: #0f172a;">{{ $contactMessage->subject }}</td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td style="padding: 16px 20px;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                    <td width="120" style="font-size: 13px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em;">Submitted At</td>
                    <td style="font-size: 14px; color: #334155;">{{ $contactMessage->created_at ? $contactMessage->created_at->format('M d, Y \a\t h:i A T') : now()->format('M d, Y \a\t h:i A T') }}</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<!-- Message Content Card -->
<div style="margin-bottom: 28px;">
    <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #475569; margin-bottom: 8px;">
        Complete Message Content:
    </div>
    <div style="background-color: #0d121d; color: #e2e8f0; border-radius: 8px; border: 1px solid #1e293b; padding: 20px; font-size: 14.5px; line-height: 1.7; white-space: pre-wrap; word-break: break-word; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;">
{{ $contactMessage->message }}
    </div>
</div>

<!-- Action CTA Buttons -->
<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
    <tr>
        <td align="left">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="border-radius: 6px; background-color: #0047ff; text-align: center;">
                        <a href="mailto:{{ $contactMessage->email }}?subject={{ rawurlencode('Re: ' . $contactMessage->subject) }}" target="_blank" style="background: linear-gradient(135deg, #0047ff 0%, #0066ff 100%); border: 1px solid #0047ff; font-size: 14px; font-weight: 700; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 6px; display: inline-block;">
                            Reply to {{ $contactMessage->name }} &rarr;
                        </a>
                    </td>
                    <td width="16"></td>
                    <td>
                        <a href="{{ rtrim($websiteUrl, '/') . '/admin/messages/' . $contactMessage->id }}" target="_blank" style="font-size: 14px; font-weight: 600; color: #475569; text-decoration: none; padding: 12px 18px; border: 1px solid #cbd5e1; border-radius: 6px; display: inline-block;">
                            View in Admin Inbox
                        </a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
@endsection


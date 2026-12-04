@extends('emails.layouts.master')

@section('title', 'SMTP Configuration Test | ' . $websiteName)
@section('badge', 'Diagnostics')
@section('preheader', 'SMTP Connection Test succeeded for ' . $websiteName)

@section('content')
<h2 style="margin: 0 0 16px 0; font-size: 20px; font-weight: 700; color: #0f172a;">
    SMTP Connection Test Successful
</h2>

<p style="margin: 0 0 20px 0; color: #334155; font-size: 15px; line-height: 1.6;">
    This is an automated test message sent from the <strong>{{ $websiteName }}</strong> Admin Mail Management System.
</p>

<div style="background-color: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; padding: 18px 20px; margin-bottom: 24px;">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td width="28" style="vertical-align: top;">
                <span style="display: inline-block; width: 22px; height: 22px; border-radius: 50%; background-color: #10b981; color: #ffffff; text-align: center; line-height: 22px; font-size: 14px; font-weight: bold;">&check;</span>
            </td>
            <td style="padding-left: 10px; vertical-align: top;">
                <div style="font-size: 14px; font-weight: 700; color: #065f46; margin-bottom: 2px;">
                    Mail Transport Handshake Verified
                </div>
                <div style="font-size: 13px; color: #047857; line-height: 1.5;">
                    Your SMTP server accepted and delivered this email message over the configured transport socket.
                </div>
            </td>
        </tr>
    </table>
</div>

<div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; margin-bottom: 10px;">
    Diagnostics &amp; Environment:
</div>

<table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 24px;">
    <tr>
        <td style="padding: 12px 18px; border-bottom: 1px solid #e2e8f0;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                    <td width="140" style="font-size: 13px; font-weight: 600; color: #64748b;">Mail Transport</td>
                    <td style="font-size: 14px; font-weight: 600; color: #0f172a; text-transform: uppercase;">{{ $transport }}</td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td style="padding: 12px 18px; border-bottom: 1px solid #e2e8f0;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                    <td width="140" style="font-size: 13px; font-weight: 600; color: #64748b;">SMTP Host / Port</td>
                    <td style="font-size: 14px; color: #334155;">{{ $host ?? 'N/A' }}:{{ $port ?? 'N/A' }} ({{ strtoupper($encryption ?: 'None') }})</td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td style="padding: 12px 18px; border-bottom: 1px solid #e2e8f0;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                    <td width="140" style="font-size: 13px; font-weight: 600; color: #64748b;">From Address</td>
                    <td style="font-size: 14px; color: #334155;">{{ $fromAddress }} ({{ $fromName }})</td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td style="padding: 12px 18px;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                    <td width="140" style="font-size: 13px; font-weight: 600; color: #64748b;">Dispatched At</td>
                    <td style="font-size: 14px; color: #334155;">{{ now()->format('M d, Y \a\t h:i:s A T') }}</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<p style="margin: 0; color: #64748b; font-size: 13px;">
    If you received this message, your portfolio email configuration is operational and ready to send contact notifications.
</p>
@endsection


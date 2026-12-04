<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Portfolio Contact Message</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #0b0f17;
            color: #e2e8f0;
            margin: 0;
            padding: 24px;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #111827;
            border: 1px solid #1f2937;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
        }
        .email-header {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            padding: 24px 32px;
            color: #ffffff;
        }
        .email-header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        .email-header p {
            margin: 6px 0 0 0;
            font-size: 13px;
            color: #e0e7ff;
        }
        .email-body {
            padding: 32px;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 24px;
            border-collapse: collapse;
        }
        .meta-table td {
            padding: 8px 0;
            font-size: 14px;
            vertical-align: top;
        }
        .meta-label {
            width: 100px;
            color: #94a3b8;
            font-weight: 600;
        }
        .meta-value {
            color: #f1f5f9;
        }
        .message-box {
            background-color: #0d121d;
            border: 1px solid #1e293b;
            border-radius: 8px;
            padding: 20px;
            font-size: 15px;
            line-height: 1.6;
            color: #cbd5e1;
            white-space: pre-wrap;
            word-break: break-word;
            margin-bottom: 28px;
        }
        .action-btn {
            display: inline-block;
            background-color: #4f46e5;
            color: #ffffff !important;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
        }
        .email-footer {
            padding: 20px 32px;
            background-color: #0b0f17;
            border-top: 1px solid #1e293b;
            text-align: center;
            font-size: 12px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>New Portfolio Inquiry</h1>
            <p>PROGRAMMER BRIJESH &bull; Contact Management System</p>
        </div>
        <div class="email-body">
            <table class="meta-table">
                <tr>
                    <td class="meta-label">From:</td>
                    <td class="meta-value"><strong>{{ $contactMessage->name }}</strong> (&lt;{{ $contactMessage->email }}&gt;)</td>
                </tr>
                <tr>
                    <td class="meta-label">Subject:</td>
                    <td class="meta-value"><strong>{{ $contactMessage->subject }}</strong></td>
                </tr>
                <tr>
                    <td class="meta-label">Date:</td>
                    <td class="meta-value">{{ $contactMessage->created_at->format('M d, Y \a\t h:i A') }}</td>
                </tr>
            </table>

            <div style="font-size: 13px; font-weight: 600; text-transform: uppercase; color: #94a3b8; margin-bottom: 8px; letter-spacing: 0.05em;">
                Message Content:
            </div>

            <div class="message-box">{{ $contactMessage->message }}</div>

            <div style="text-align: center;">
                <a href="{{ route('admin.messages.show', $contactMessage->id) }}" class="action-btn">
                    View in Admin Inbox &rarr;
                </a>
            </div>
        </div>
        <div class="email-footer">
            This notification was generated automatically by the portfolio contact system at {{ config('app.url') }}.
        </div>
    </div>
</body>
</html>


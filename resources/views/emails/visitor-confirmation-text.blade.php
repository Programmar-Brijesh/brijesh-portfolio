Hello {{ $contactMessage->name }},

Thank you for reaching out and contacting {{ $websiteName }}.

This email confirms that your message has been successfully received.

I appreciate you taking the time to get in touch. I will review your message and get back to you as soon as possible.

MESSAGE REFERENCE:
------------------------------------------------------
Name: {{ $contactMessage->name }}
Subject: {{ $contactMessage->subject }}
Submission Date: {{ $contactMessage->created_at ? $contactMessage->created_at->format('M d, Y h:i A') : now()->format('M d, Y h:i A') }}

SUBMITTED MESSAGE:
------------------------------------------------------
{{ $contactMessage->message }}

------------------------------------------------------
Regards,

{{ $ownerName ?? 'Brijesh Verma' }}
{{ $websiteName }}
{{ $websiteUrl }}


NEW CONTACT MESSAGE RECEIVED
======================================================
Website: {{ $websiteName }} ({{ $websiteUrl }})

A new message has been submitted through your contact form.

SENDER DETAILS:
------------------------------------------------------
Name: {{ $contactMessage->name }}
Email: {{ $contactMessage->email }}
Subject: {{ $contactMessage->subject }}
Date: {{ $contactMessage->created_at ? $contactMessage->created_at->format('M d, Y h:i A') : now()->format('M d, Y h:i A') }}

MESSAGE CONTENT:
------------------------------------------------------
{{ $contactMessage->message }}

------------------------------------------------------
Reply directly to this email to contact {{ $contactMessage->name }} at {{ $contactMessage->email }}.
Admin Inbox: {{ rtrim($websiteUrl, '/') . '/admin/messages/' . $contactMessage->id }}


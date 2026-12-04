SMTP CONFIGURATION TEST SUCCESSFUL
======================================================
Website: {{ $websiteName }} ({{ $websiteUrl }})

This is an automated test message confirming that your SMTP settings are operational.

DIAGNOSTICS:
------------------------------------------------------
Transport: {{ $transport }}
Host / Port: {{ $host ?? 'N/A' }}:{{ $port ?? 'N/A' }} ({{ strtoupper($encryption ?: 'None') }})
From Address: {{ $fromAddress }} ({{ $fromName }})
Timestamp: {{ now()->format('Y-m-d H:i:s T') }}

Your mail server accepted and processed this test message successfully.


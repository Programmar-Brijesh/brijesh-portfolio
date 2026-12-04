<?php

namespace App\Mail;

use App\Models\Profile;
use App\Models\WebsiteSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SmtpTestMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $websiteName;
    public string $websiteUrl;
    public ?string $websiteLogoUrl;
    public string $brandText;
    public string $ownerName;

    /**
     * Create a new test email instance.
     *
     * @param string|null $recipient
     * @param array<string, mixed> $diagnostics
     */
    public function __construct(
        public ?string $recipient = null,
        public array $diagnostics = []
    ) {
        $websiteSetting = WebsiteSetting::getSingleton();
        $profile = Profile::first();

        $this->websiteName = $websiteSetting->website_name ?: 'Programmer Brijesh';
        $this->websiteUrl = rtrim(config('app.url') ?: 'https://programmerbrijesh.com', '/');
        $this->websiteLogoUrl = $websiteSetting->navbar_logo_url;
        $this->brandText = $websiteSetting->navbar_brand_text ?: 'PROGRAMMER BRIJESH';
        $this->ownerName = $profile?->full_name ?: 'Brijesh Verma';
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'SMTP Configuration Test | ' . $this->websiteName,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.smtp-test',
            text: 'emails.smtp-test-text',
            with: array_merge([
                'websiteName' => $this->websiteName,
                'websiteUrl' => $this->websiteUrl,
                'websiteLogoUrl' => $this->websiteLogoUrl,
                'brandText' => $this->brandText,
                'ownerName' => $this->ownerName,
                'transport' => $this->diagnostics['transport'] ?? 'smtp',
                'host' => $this->diagnostics['host'] ?? null,
                'port' => $this->diagnostics['port'] ?? null,
                'encryption' => $this->diagnostics['encryption'] ?? null,
                'fromAddress' => $this->diagnostics['from_address'] ?? config('mail.from.address'),
                'fromName' => $this->diagnostics['from_name'] ?? config('mail.from.name'),
            ], $this->diagnostics),
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

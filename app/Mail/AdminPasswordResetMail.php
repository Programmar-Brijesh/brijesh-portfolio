<?php

namespace App\Mail;

use App\Models\Profile;
use App\Models\WebsiteSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminPasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $resetUrl;
    public string $websiteName;
    public string $websiteUrl;
    public ?string $websiteLogoUrl;
    public string $brandText;
    public string $ownerName;
    public string $adminEmail;
    public int $expiresInMinutes;

    /**
     * Create a new message instance.
     */
    public function __construct(
        string $resetUrl,
        string $adminEmail,
        int $expiresInMinutes = 5,
        ?string $websiteName = null,
        ?string $websiteUrl = null,
        ?string $websiteLogoUrl = null,
        ?string $brandText = null,
        ?string $ownerName = null
    ) {
        $websiteSetting = WebsiteSetting::getSingleton();
        $profile = Profile::first();

        $this->resetUrl = $resetUrl;
        $this->adminEmail = $adminEmail;
        $this->expiresInMinutes = $expiresInMinutes;

        $this->websiteName = $websiteName ?: ($websiteSetting->website_name ?: 'Programmer Brijesh');
        $this->websiteUrl = $websiteUrl ?: rtrim((string) config('app.url', 'https://programmerbrijesh.com'), '/');
        $this->websiteLogoUrl = $websiteLogoUrl ?: $websiteSetting->navbar_logo_url;
        $this->brandText = $brandText ?: ($websiteSetting->navbar_brand_text ?: 'PROGRAMMER BRIJESH');
        $this->ownerName = $ownerName ?: ($profile?->full_name ?: 'Brijesh Verma');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Admin Password Reset Request | ' . $this->websiteName,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-password-reset',
            text: 'emails.admin-password-reset-text',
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

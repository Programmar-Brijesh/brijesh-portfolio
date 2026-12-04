<?php

namespace App\Mail;

use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\WebsiteSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VisitorContactConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $websiteName;
    public string $websiteUrl;
    public ?string $websiteLogoUrl;
    public string $brandText;
    public string $ownerName;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public ContactMessage $contactMessage,
        ?string $websiteName = null,
        ?string $websiteUrl = null,
        ?string $websiteLogoUrl = null,
        ?string $brandText = null,
        ?string $ownerName = null
    ) {
        $websiteSetting = WebsiteSetting::getSingleton();
        $profile = Profile::first();

        $this->websiteName = $websiteName ?: ($websiteSetting->website_name ?: 'Programmer Brijesh');
        $this->websiteUrl = $websiteUrl ?: rtrim(config('app.url') ?: 'https://programmerbrijesh.com', '/');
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
            subject: 'We Received Your Message | ' . $this->websiteName,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.visitor-confirmation',
            text: 'emails.visitor-confirmation-text',
            with: [
                'contactMessage' => $this->contactMessage,
                'websiteName' => $this->websiteName,
                'websiteUrl' => $this->websiteUrl,
                'websiteLogoUrl' => $this->websiteLogoUrl,
                'brandText' => $this->brandText,
                'ownerName' => $this->ownerName,
            ],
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


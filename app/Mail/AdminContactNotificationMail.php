<?php

namespace App\Mail;

use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\WebsiteSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminContactNotificationMail extends NewContactMessageMail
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
        ContactMessage $contactMessage,
        ?string $websiteName = null,
        ?string $websiteUrl = null,
        ?string $websiteLogoUrl = null,
        ?string $brandText = null,
        ?string $ownerName = null
    ) {
        parent::__construct($contactMessage);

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
            subject: 'New Contact Message Received | ' . $this->websiteName,
            replyTo: [
                new Address($this->contactMessage->email, $this->contactMessage->name),
            ],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-contact-notification',
            text: 'emails.admin-contact-notification-text',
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
}


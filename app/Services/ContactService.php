<?php

namespace App\Services;

use App\Mail\NewContactMessageMail;
use App\Models\ContactMessage;
use App\Models\MailSetting;
use App\Models\Profile;
use App\Models\User;
use App\Services\MailConfigurationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactService
{
    /**
     * Create and persist a new contact message, then trigger safe admin notification.
     *
     * @param array<string, mixed> $data
     * @param string|null $ipAddress
     * @return ContactMessage
     */
    public function createMessage(array $data, ?string $ipAddress = null): ContactMessage
    {
        // Privacy-conscious IP hashing (no raw IP stored)
        $ipHash = $ipAddress ? hash('sha256', $ipAddress . config('app.key')) : null;

        $message = ContactMessage::create([
            'name' => trim((string) ($data['name'] ?? '')),
            'email' => strtolower(trim((string) ($data['email'] ?? ''))),
            'subject' => trim((string) ($data['subject'] ?? '')),
            'message' => trim((string) ($data['message'] ?? '')),
            'status' => ContactMessage::STATUS_UNREAD,
            'ip_hash' => $ipHash,
        ]);

        // Trigger safe email notification
        $this->sendNotificationEmail($message);

        return $message;
    }

    /**
     * Send email notifications with failure resilience.
     */
    protected function sendNotificationEmail(ContactMessage $message): void
    {
        try {
            /** @var MailConfigurationService $mailService */
            $mailService = app(MailConfigurationService::class);
            $mailService->sendContactNotifications($message);
        } catch (Throwable $e) {
            // Log notification error safely without exposing confidential credentials or message bodies
            Log::warning('Contact notification processing failed: ' . $e->getMessage(), [
                'message_id' => $message->id,
            ]);
        }
    }

    /**
     * Resolve the recipient email for contact notifications.
     */
    public function resolveAdminRecipientEmail(): ?string
    {
        try {
            $setting = MailSetting::where('is_singleton', true)->first();
            if ($setting && ! empty($setting->admin_notification_email)) {
                return $setting->admin_notification_email;
            }
        } catch (Throwable) {
            // Table might not exist during early migrations
        }

        // 1. Explicit admin contact recipient from env/config
        if (config('mail.admin_recipient')) {
            return config('mail.admin_recipient');
        }

        if (env('ADMIN_EMAIL')) {
            return env('ADMIN_EMAIL');
        }

        // 2. Profile email in database
        $profile = Profile::first();
        if ($profile && ! empty($profile->email)) {
            return $profile->email;
        }

        // 3. First administrator user in database
        $adminUser = User::where('is_admin', true)->first();
        if ($adminUser && ! empty($adminUser->email)) {
            return $adminUser->email;
        }

        // 4. Default mail sender address
        return config('mail.from.address');
    }

    /**
     * Retrieve paginated messages for admin inbox with optional filtering and search.
     *
     * @param string|null $status
     * @param string|null $search
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginatedMessages(?string $status = null, ?string $search = null, int $perPage = 15): LengthAwarePaginator
    {
        $query = ContactMessage::query();

        if ($status === ContactMessage::STATUS_UNREAD) {
            $query->unread();
        } elseif ($status === ContactMessage::STATUS_READ) {
            $query->read();
        }

        if (! empty($search)) {
            $query->search($search);
        }

        return $query->latest('created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Retrieve a contact message by ID or fail.
     */
    public function getMessageById(int $id): ContactMessage
    {
        return ContactMessage::findOrFail($id);
    }

    /**
     * Mark a contact message as read.
     */
    public function markAsRead(int|ContactMessage $message): ContactMessage
    {
        $model = $message instanceof ContactMessage ? $message : $this->getMessageById($message);
        $model->markAsRead();
        return $model;
    }

    /**
     * Mark a contact message as unread.
     */
    public function markAsUnread(int|ContactMessage $message): ContactMessage
    {
        $model = $message instanceof ContactMessage ? $message : $this->getMessageById($message);
        $model->markAsUnread();
        return $model;
    }

    /**
     * Toggle the read status of a message.
     */
    public function toggleReadStatus(int|ContactMessage $message): ContactMessage
    {
        $model = $message instanceof ContactMessage ? $message : $this->getMessageById($message);
        $model->toggleStatus();
        return $model;
    }

    /**
     * Delete a contact message.
     */
    public function deleteMessage(int|ContactMessage $message): bool
    {
        $model = $message instanceof ContactMessage ? $message : $this->getMessageById($message);
        return (bool) $model->delete();
    }

    /**
     * Count total unread messages.
     */
    public function getUnreadCount(): int
    {
        return ContactMessage::unread()->count();
    }

    /**
     * Count total messages in database.
     */
    public function getTotalCount(): int
    {
        return ContactMessage::count();
    }

    /**
     * Retrieve recent messages for dashboard display.
     *
     * @param int $limit
     * @return Collection<int, ContactMessage>
     */
    public function getRecentMessages(int $limit = 5): Collection
    {
        return ContactMessage::latest('created_at')->take($limit)->get();
    }
}


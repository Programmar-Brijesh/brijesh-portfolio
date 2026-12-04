<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    public const STATUS_UNREAD = 'unread';
    public const STATUS_READ = 'read';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'contact_messages';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'status',
        'is_read',
        'ip_hash',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_read' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Bootstrap the model and its traits.
     */
    protected static function booted(): void
    {
        static::saving(function (ContactMessage $message) {
            if ($message->isDirty('status') && ! $message->isDirty('is_read')) {
                $message->is_read = ($message->status === self::STATUS_READ);
            } elseif ($message->isDirty('is_read') && ! $message->isDirty('status')) {
                $message->status = $message->is_read ? self::STATUS_READ : self::STATUS_UNREAD;
            }
        });
    }

    /**
     * Check if message is currently unread.
     */
    public function isUnread(): bool
    {
        return $this->status === self::STATUS_UNREAD;
    }

    /**
     * Check if message is currently read.
     */
    public function isRead(): bool
    {
        return $this->status === self::STATUS_READ;
    }

    /**
     * Mark the message as read.
     */
    public function markAsRead(): bool
    {
        $this->status = self::STATUS_READ;
        $this->is_read = true;
        return $this->save();
    }

    /**
     * Mark the message as unread.
     */
    public function markAsUnread(): bool
    {
        $this->status = self::STATUS_UNREAD;
        $this->is_read = false;
        return $this->save();
    }

    /**
     * Toggle status between unread and read.
     */
    public function toggleStatus(): bool
    {
        $this->status = $this->isUnread() ? self::STATUS_READ : self::STATUS_UNREAD;
        $this->is_read = ($this->status === self::STATUS_READ);
        return $this->save();
    }

    /**
     * Scope query to unread messages.
     *
     * @param Builder<ContactMessage> $query
     * @return Builder<ContactMessage>
     */
    public function scopeUnread(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_UNREAD);
    }

    /**
     * Scope query to read messages.
     *
     * @param Builder<ContactMessage> $query
     * @return Builder<ContactMessage>
     */
    public function scopeRead(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_READ);
    }

    /**
     * Scope query to search term across name, email, and subject.
     *
     * @param Builder<ContactMessage> $query
     * @param string|null $term
     * @return Builder<ContactMessage>
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        $term = trim($term);

        return $query->where(function (Builder $subQuery) use ($term) {
            $subQuery->where('name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('subject', 'like', "%{$term}%");
        });
    }
}

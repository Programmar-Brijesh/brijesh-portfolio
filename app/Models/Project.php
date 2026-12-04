<?php

namespace App\Models;

use App\Support\TagParser;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'projects';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'full_description',
        'category',
        'status',
        'thumbnail_path',
        'gallery_images',
        'image_alt',
        'technologies',
        'live_demo_url',
        'github_url',
        'documentation_url',
        'is_featured',
        'is_published',
        'display_order',
        'start_date',
        'completion_date',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'gallery_images' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'display_order' => 'integer',
            'start_date' => 'date',
            'completion_date' => 'date',
        ];
    }

    /**
     * Get and set the technologies attribute as a clean, normalized, individual tag list.
     */
    protected function technologies(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => TagParser::parse($value),
            set: fn ($value) => json_encode(TagParser::parse($value)),
        );
    }

    /**
     * Get the public URL for the project thumbnail if the file actually exists.
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        if (! $this->thumbnail_path) {
            return null;
        }

        // Handle external URLs
        if (filter_var($this->thumbnail_path, FILTER_VALIDATE_URL)) {
            return $this->thumbnail_path;
        }

        // Verify local file exists before outputting an img src
        if (file_exists(public_path($this->thumbnail_path))) {
            return asset($this->thumbnail_path);
        }

        return null;
    }



    /**
     * Human-readable project status string.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'in_progress' => 'In Progress',
            'discontinued' => 'Discontinued',
            default => 'Completed',
        };
    }

    /**
     * CSS badge class corresponding to project status.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'in_progress' => 'badge-admin-info',
            'discontinued' => 'badge-admin-danger',
            default => 'badge-admin-success',
        };
    }

    /**
     * Scope a query to only include published projects.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope a query to only include featured projects.
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope a query to order projects by display order and recency.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('display_order', 'asc')->orderBy('created_at', 'desc');
    }

    /**
     * Scope a query to filter projects by category if specified.
     */
    public function scopeCategory(Builder $query, ?string $category): Builder
    {
        if (! empty($category)) {
            return $query->where('category', $category);
        }

        return $query;
    }

    /**
     * Scope a query to search projects by title or description.
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (! empty($search)) {
            return $query->where(function (Builder $subQuery) use ($search) {
                $subQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        return $query;
    }
}


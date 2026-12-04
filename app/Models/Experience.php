<?php

namespace App\Models;

use App\Support\TagParser;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'experiences';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'job_title',
        'company_name',
        'employment_type',
        'work_location',
        'work_mode',
        'short_description',
        'detailed_responsibilities',
        'technologies',
        'start_date',
        'end_date',
        'is_current',
        'company_website',
        'company_logo_path',
        'display_order',
        'is_featured',
        'is_published',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_current' => 'boolean',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'display_order' => 'integer',
    ];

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
     * Available employment types.
     *
     * @var array<int, string>
     */
    public const EMPLOYMENT_TYPES = [
        'Full-time',
        'Part-time',
        'Internship',
        'Freelance',
        'Contract',
        'Other',
    ];

    /**
     * Available work modes.
     *
     * @var array<int, string>
     */
    public const WORK_MODES = [
        'On-site',
        'Remote',
        'Hybrid',
        'Other',
    ];

    // =========================================================================
    // Accessors & Helpers
    // =========================================================================

    /**
     * Get the absolute public URL for the company logo.
     */
    public function getCompanyLogoUrlAttribute(): ?string
    {
        if ($this->company_logo_path) {
            return asset($this->company_logo_path);
        }

        return null;
    }

    /**
     * Get formatted readable duration string (e.g. "Mar 2023 – Present").
     */
    public function getDurationLabelAttribute(): string
    {
        $start = $this->start_date ? $this->start_date->format('M Y') : '';
        if ($this->is_current) {
            return $start ? "{$start} – Present" : 'Present';
        }

        $end = $this->end_date ? $this->end_date->format('M Y') : 'Present';
        return "{$start} – {$end}";
    }

    /**
     * Get badge color class for employment type.
     */
    public function getEmploymentBadgeClassAttribute(): string
    {
        return match (strtolower($this->employment_type ?? '')) {
            'full-time' => 'badge-admin-success',
            'internship' => 'badge-admin-info',
            'freelance', 'contract' => 'badge-admin-warning',
            default => 'badge-admin-info',
        };
    }

    // =========================================================================
    // Query Scopes
    // =========================================================================

    /**
     * Scope a query to only include published records.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope a query to only include featured records.
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope a query to currently active roles.
     */
    public function scopeCurrent(Builder $query): Builder
    {
        return $query->where('is_current', true);
    }

    /**
     * Scope a query to order by display order, then current roles first, then recent start date.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('display_order', 'asc')
            ->orderBy('is_current', 'desc')
            ->orderBy('start_date', 'desc');
    }

    /**
     * Scope a query to search across job title, company name, description, and technologies.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function (Builder $sub) use ($term) {
            $sub->where('job_title', 'like', "%{$term}%")
                ->orWhere('company_name', 'like', "%{$term}%")
                ->orWhere('work_location', 'like', "%{$term}%")
                ->orWhere('short_description', 'like', "%{$term}%")
                ->orWhere('detailed_responsibilities', 'like', "%{$term}%");
        });
    }
}


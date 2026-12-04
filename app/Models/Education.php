<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'educations';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'institution_name',
        'degree',
        'field_of_study',
        'education_level',
        'location',
        'start_date',
        'end_date',
        'is_current',
        'grade',
        'description',
        'institution_website',
        'institution_logo_path',
        'display_order',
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
        'is_published' => 'boolean',
        'display_order' => 'integer',
    ];

    /**
     * Standard education levels.
     *
     * @var array<int, string>
     */
    public const EDUCATION_LEVELS = [
        'High School',
        'Diploma',
        "Bachelor's",
        "Master's",
        'Other',
    ];

    // =========================================================================
    // Accessors & Helpers
    // =========================================================================

    /**
     * Get the absolute public URL for the institution logo.
     */
    public function getInstitutionLogoUrlAttribute(): ?string
    {
        if ($this->institution_logo_path) {
            return asset($this->institution_logo_path);
        }

        return null;
    }

    /**
     * Get formatted readable duration string (e.g. "Aug 2020 – Jul 2024").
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
     * Scope a query to ongoing education.
     */
    public function scopeCurrent(Builder $query): Builder
    {
        return $query->where('is_current', true);
    }

    /**
     * Scope a query to order by display order, then ongoing studies first, then recent start date.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('display_order', 'asc')
            ->orderBy('is_current', 'desc')
            ->orderBy('start_date', 'desc');
    }

    /**
     * Scope a query to search across institution, degree, field of study, and location.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function (Builder $sub) use ($term) {
            $sub->where('institution_name', 'like', "%{$term}%")
                ->orWhere('degree', 'like', "%{$term}%")
                ->orWhere('field_of_study', 'like', "%{$term}%")
                ->orWhere('location', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        });
    }
}


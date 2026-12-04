<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'skills';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'category',
        'proficiency_level',
        'proficiency_percentage',
        'icon_name',
        'short_description',
        'years_of_experience',
        'is_featured',
        'is_published',
        'display_order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'proficiency_percentage' => 'integer',
        'years_of_experience' => 'float',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'display_order' => 'integer',
    ];

    /**
     * Default category options for UI suggestions.
     *
     * @var array<int, string>
     */
    public const DEFAULT_CATEGORIES = [
        'Backend Development',
        'Frontend Development',
        'Programming Languages',
        'Database',
        'Frameworks',
        'Tools & Technologies',
        'DevOps & Cloud',
        'Other',
    ];

    /**
     * Standard proficiency level options.
     *
     * @var array<int, string>
     */
    public const PROFICIENCY_LEVELS = [
        'Beginner',
        'Intermediate',
        'Advanced',
        'Expert',
    ];

    // =========================================================================
    // Accessors & Helpers
    // =========================================================================

    /**
     * Get a Bootstrap color class based on the proficiency level.
     */
    public function getProficiencyBadgeClassAttribute(): string
    {
        return match (strtolower($this->proficiency_level ?? '')) {
            'expert' => 'badge-admin-success',
            'advanced' => 'badge-admin-info',
            'intermediate' => 'badge-admin-warning',
            'beginner' => 'badge-admin-danger',
            default => 'badge-admin-info',
        };
    }

    /**
     * Get the normalized Bootstrap Icon or icon class.
     */
    public function getIconClassAttribute(): string
    {
        $raw = trim($this->icon_name ?? '');
        if (empty($raw)) {
            return 'bi bi-stars';
        }

        // If it starts with 'bi-' without 'bi ', prepend 'bi '
        if (str_starts_with($raw, 'bi-')) {
            return 'bi ' . $raw;
        }

        return $raw;
    }

    // =========================================================================
    // Query Scopes
    // =========================================================================

    /**
     * Scope a query to only include published skills.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope a query to only include featured skills.
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope a query to order by display order and name.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query
            ->orderBy('display_order', 'asc')
            ->orderBy('name', 'asc');
    }

    /**
     * Scope a query to filter by category.
     */
    public function scopeCategory(Builder $query, ?string $category): Builder
    {
        if (empty($category)) {
            return $query;
        }

        return $query->where('category', $category);
    }

    /**
     * Scope a query to search across name, category, and short description.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function (Builder $sub) use ($term) {
            $sub
                ->where('name', 'like', "%{$term}%")
                ->orWhere('category', 'like', "%{$term}%")
                ->orWhere('short_description', 'like', "%{$term}%");
        });
    }
}

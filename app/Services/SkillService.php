<?php

namespace App\Services;

use App\Models\Skill;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class SkillService
{
    // =========================================================================
    // Public Portfolio Preparation Queries
    // =========================================================================

    /**
     * Get published skills for the public portfolio.
     * Draft skills are strictly excluded.
     *
     * @param string|null $category
     * @return Collection<int, Skill>
     */
    public function getPublishedSkills(?string $category = null): Collection
    {
        return Skill::query()
            ->published()
            ->category($category)
            ->ordered()
            ->get();
    }

    /**
     * Get published skills grouped by category for portfolio section tabs.
     *
     * @return \Illuminate\Support\Collection<string, Collection<int, Skill>>
     */
    public function getGroupedPublishedSkills(): \Illuminate\Support\Collection
    {
        return $this->getPublishedSkills()->groupBy('category');
    }

    /**
     * Get featured published skills for the portfolio hero / highlights.
     *
     * @param int|null $limit
     * @return Collection<int, Skill>
     */
    public function getFeaturedSkills(?int $limit = null): Collection
    {
        $query = Skill::query()
            ->published()
            ->featured()
            ->ordered();

        if ($limit !== null && $limit > 0) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * Get distinct categories from published skills.
     *
     * @return array<int, string>
     */
    public function getPublishedCategories(): array
    {
        return Skill::query()
            ->published()
            ->distinct()
            ->orderBy('category', 'asc')
            ->pluck('category')
            ->filter()
            ->values()
            ->all();
    }

    // =========================================================================
    // Admin Management Operations
    // =========================================================================

    /**
     * Get paginated skills for the admin listing with search and filters.
     *
     * @param array<string, mixed> $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function listSkills(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Skill::query();

        // 1. Search term (name, category, description)
        if (!empty($filters['search'])) {
            $query->search(trim($filters['search']));
        }

        // 2. Category filter
        if (!empty($filters['category'])) {
            $query->category($filters['category']);
        }

        // 3. Proficiency level filter
        if (!empty($filters['proficiency_level'])) {
            $query->where('proficiency_level', $filters['proficiency_level']);
        }

        // 4. Publication status (published / draft)
        if (isset($filters['is_published']) && $filters['is_published'] !== '') {
            $query->where('is_published', (bool) $filters['is_published']);
        }

        // 5. Featured filter
        if (isset($filters['is_featured']) && $filters['is_featured'] !== '') {
            $query->where('is_featured', (bool) $filters['is_featured']);
        }

        // Order by display_order ascending, then name ascending
        return $query->ordered()->paginate($perPage);
    }

    /**
     * Get all known categories (defaults + database distinct values) for dropdowns/datalists.
     *
     * @return array<int, string>
     */
    public function getAllCategories(): array
    {
        $dbCategories = Skill::distinct()->pluck('category')->filter()->values()->all();
        $merged = array_unique(array_merge(Skill::DEFAULT_CATEGORIES, $dbCategories));
        sort($merged);

        return array_values($merged);
    }

    /**
     * Create a new skill.
     *
     * @param array<string, mixed> $data
     * @return Skill
     */
    public function createSkill(array $data): Skill
    {
        return Skill::create($data);
    }

    /**
     * Update an existing skill.
     *
     * @param Skill $skill
     * @param array<string, mixed> $data
     * @return Skill
     */
    public function updateSkill(Skill $skill, array $data): Skill
    {
        $skill->update($data);

        return $skill;
    }

    /**
     * Delete a skill.
     *
     * @param Skill $skill
     * @return bool
     */
    public function deleteSkill(Skill $skill): bool
    {
        return (bool) $skill->delete();
    }

    /**
     * Bulk delete skills by IDs in a database transaction.
     *
     * @param array<int, int> $ids
     * @return int Number of deleted records
     */
    public function bulkDeleteSkills(array $ids): int
    {
        if (empty($ids)) {
            return 0;
        }

        return DB::transaction(function () use ($ids) {
            $skills = Skill::whereIn('id', $ids)->get();
            $deletedCount = 0;

            foreach ($skills as $skill) {
                if ($skill->delete()) {
                    $deletedCount++;
                }
            }

            return $deletedCount;
        });
    }
}

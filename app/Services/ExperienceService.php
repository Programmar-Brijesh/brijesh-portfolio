<?php

namespace App\Services;

use App\Models\Experience;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ExperienceService
{
    /**
     * Public upload directory relative to public_path.
     */
    protected const UPLOAD_DIR = 'uploads/experiences';

    // =========================================================================
    // Public Portfolio Preparation Queries
    // =========================================================================

    /**
     * Get published experiences for public portfolio timeline.
     * Draft records are strictly excluded.
     *
     * @return Collection<int, Experience>
     */
    public function getPublishedExperiences(): Collection
    {
        return Experience::query()
            ->published()
            ->ordered()
            ->get();
    }

    /**
     * Get published and featured experiences.
     *
     * @param int|null $limit
     * @return Collection<int, Experience>
     */
    public function getFeaturedExperiences(?int $limit = null): Collection
    {
        $query = Experience::query()
            ->published()
            ->featured()
            ->ordered();

        if ($limit !== null && $limit > 0) {
            $query->limit($limit);
        }

        return $query->get();
    }

    // =========================================================================
    // Admin Operations
    // =========================================================================

    /**
     * Get paginated experiences for the admin portal.
     *
     * @param array<string, mixed> $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function listExperiences(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Experience::query();

        if (!empty($filters['search'])) {
            $query->search(trim($filters['search']));
        }

        if (!empty($filters['employment_type'])) {
            $query->where('employment_type', $filters['employment_type']);
        }

        if (!empty($filters['work_mode'])) {
            $query->where('work_mode', $filters['work_mode']);
        }

        if (isset($filters['is_current']) && $filters['is_current'] !== '') {
            $query->where('is_current', (bool) $filters['is_current']);
        }

        if (isset($filters['is_published']) && $filters['is_published'] !== '') {
            $query->where('is_published', (bool) $filters['is_published']);
        }

        return $query->ordered()->paginate($perPage);
    }

    /**
     * Create a new experience record.
     *
     * @param array<string, mixed> $data
     * @param UploadedFile|null $logo
     * @return Experience
     */
    public function createExperience(array $data, ?UploadedFile $logo = null): Experience
    {
        // Enforce: If currently working here, end date must be null
        if (!empty($data['is_current'])) {
            $data['end_date'] = null;
        }

        // Process technologies
        if (isset($data['technologies'])) {
            $data['technologies'] = $this->parseTechnologies($data['technologies']);
        }

        // Handle logo upload
        if ($logo && $logo->isValid()) {
            $data['company_logo_path'] = $this->storeLogo($logo);
        }

        return Experience::create($data);
    }

    /**
     * Update an existing experience record.
     *
     * @param Experience $experience
     * @param array<string, mixed> $data
     * @param UploadedFile|null $logo
     * @param bool $removeLogo
     * @return Experience
     */
    public function updateExperience(
        Experience $experience,
        array $data,
        ?UploadedFile $logo = null,
        bool $removeLogo = false
    ): Experience {
        $oldLogoPath = $experience->company_logo_path;

        // Enforce: If currently working here, end date must be null
        if (!empty($data['is_current'])) {
            $data['end_date'] = null;
        }

        // Process technologies
        if (isset($data['technologies'])) {
            $data['technologies'] = $this->parseTechnologies($data['technologies']);
        }

        // Handle logo replacement or removal
        if ($logo && $logo->isValid()) {
            $data['company_logo_path'] = $this->storeLogo($logo);
        } elseif ($removeLogo) {
            $data['company_logo_path'] = null;
        }

        $experience->update($data);

        // Delete old logo after update succeeds
        if (($logo && $oldLogoPath) || ($removeLogo && $oldLogoPath)) {
            $this->deleteLogoSafely($oldLogoPath);
        }

        return $experience;
    }

    /**
     * Delete an experience record and clean up associated logo.
     *
     * @param Experience $experience
     * @return bool
     */
    public function deleteExperience(Experience $experience): bool
    {
        $logoPath = $experience->company_logo_path;
        $deleted = (bool) $experience->delete();

        if ($deleted && $logoPath) {
            $stillUsed = Experience::where('company_logo_path', $logoPath)->exists();
            if (!$stillUsed) {
                $this->deleteLogoSafely($logoPath);
            }
        }

        return $deleted;
    }

    /**
     * Bulk delete experience records by IDs in a database transaction with file cleanup.
     *
     * @param array<int, int> $ids
     * @return int Number of deleted records
     */
    public function bulkDeleteExperiences(array $ids): int
    {
        if (empty($ids)) {
            return 0;
        }

        return DB::transaction(function () use ($ids) {
            $experiences = Experience::whereIn('id', $ids)->get();
            $deletedCount = 0;
            $logosToDelete = [];

            foreach ($experiences as $experience) {
                if ($experience->company_logo_path) {
                    $logosToDelete[] = $experience->company_logo_path;
                }

                if ($experience->delete()) {
                    $deletedCount++;
                }
            }

            // Clean up logo files that are not referenced by any remaining experience record
            $uniqueLogos = array_unique(array_filter($logosToDelete));
            foreach ($uniqueLogos as $logoPath) {
                $stillUsed = Experience::where('company_logo_path', $logoPath)->exists();
                if (!$stillUsed) {
                    $this->deleteLogoSafely($logoPath);
                }
            }

            return $deletedCount;
        });
    }

    /**
     * Store uploaded company logo into public/uploads/experiences.
     *
     * @param UploadedFile $file
     * @return string
     */
    protected function storeLogo(UploadedFile $file): string
    {
        $destinationDir = public_path(self::UPLOAD_DIR);
        File::ensureDirectoryExists($destinationDir);

        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $extension = 'png';
        }

        $fileName = 'exp_' . Str::random(24) . '.' . $extension;
        $file->move($destinationDir, $fileName);

        return self::UPLOAD_DIR . '/' . $fileName;
    }

    /**
     * Safely delete a logo file verifying it stays strictly inside the designated directory.
     *
     * @param string|null $relativePath
     * @return bool
     */
    public function deleteLogoSafely(?string $relativePath): bool
    {
        if (empty($relativePath)) {
            return false;
        }

        $baseDir = realpath(public_path(self::UPLOAD_DIR));
        $targetPath = realpath(public_path($relativePath));

        if ($targetPath && $baseDir && str_starts_with($targetPath, $baseDir) && File::exists($targetPath)) {
            return File::delete($targetPath);
        }

        return false;
    }

    /**
     * Parse technologies from string or array into a clean array of strings.
     *
     * @param mixed $input
     * @return array<int, string>
     */
    public function parseTechnologies(mixed $input): array
    {
        return \App\Support\TagParser::parse($input);
    }
}


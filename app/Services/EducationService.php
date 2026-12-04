<?php

namespace App\Services;

use App\Models\Education;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class EducationService
{
    /**
     * Public upload directory relative to public_path.
     */
    protected const UPLOAD_DIR = 'uploads/educations';

    // =========================================================================
    // Public Portfolio Preparation Queries
    // =========================================================================

    /**
     * Get published education records for public portfolio.
     * Draft records are strictly excluded.
     *
     * @return Collection<int, Education>
     */
    public function getPublishedEducations(): Collection
    {
        return Education::query()
            ->published()
            ->ordered()
            ->get();
    }

    // =========================================================================
    // Admin Operations
    // =========================================================================

    /**
     * Get paginated education records for the admin portal.
     *
     * @param array<string, mixed> $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function listEducations(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Education::query();

        if (!empty($filters['search'])) {
            $query->search(trim($filters['search']));
        }

        if (!empty($filters['education_level'])) {
            $query->where('education_level', $filters['education_level']);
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
     * Create a new education record.
     *
     * @param array<string, mixed> $data
     * @param UploadedFile|null $logo
     * @return Education
     */
    public function createEducation(array $data, ?UploadedFile $logo = null): Education
    {
        // Enforce: If currently studying, end date must be null
        if (!empty($data['is_current'])) {
            $data['end_date'] = null;
        }

        // Handle logo upload
        if ($logo && $logo->isValid()) {
            $data['institution_logo_path'] = $this->storeLogo($logo);
        }

        return Education::create($data);
    }

    /**
     * Update an existing education record.
     *
     * @param Education $education
     * @param array<string, mixed> $data
     * @param UploadedFile|null $logo
     * @param bool $removeLogo
     * @return Education
     */
    public function updateEducation(
        Education $education,
        array $data,
        ?UploadedFile $logo = null,
        bool $removeLogo = false
    ): Education {
        $oldLogoPath = $education->institution_logo_path;

        // Enforce: If currently studying, end date must be null
        if (!empty($data['is_current'])) {
            $data['end_date'] = null;
        }

        // Handle logo replacement or removal
        if ($logo && $logo->isValid()) {
            $data['institution_logo_path'] = $this->storeLogo($logo);
        } elseif ($removeLogo) {
            $data['institution_logo_path'] = null;
        }

        $education->update($data);

        // Delete old logo after update succeeds
        if (($logo && $oldLogoPath) || ($removeLogo && $oldLogoPath)) {
            $this->deleteLogoSafely($oldLogoPath);
        }

        return $education;
    }

    /**
     * Delete an education record and clean up associated logo.
     *
     * @param Education $education
     * @return bool
     */
    public function deleteEducation(Education $education): bool
    {
        $logoPath = $education->institution_logo_path;
        $deleted = (bool) $education->delete();

        if ($deleted && $logoPath) {
            $stillUsed = Education::where('institution_logo_path', $logoPath)->exists();
            if (!$stillUsed) {
                $this->deleteLogoSafely($logoPath);
            }
        }

        return $deleted;
    }

    /**
     * Bulk delete education records by IDs in a database transaction with file cleanup.
     *
     * @param array<int, int> $ids
     * @return int Number of deleted records
     */
    public function bulkDeleteEducations(array $ids): int
    {
        if (empty($ids)) {
            return 0;
        }

        return DB::transaction(function () use ($ids) {
            $educations = Education::whereIn('id', $ids)->get();
            $deletedCount = 0;
            $logosToDelete = [];

            foreach ($educations as $education) {
                if ($education->institution_logo_path) {
                    $logosToDelete[] = $education->institution_logo_path;
                }

                if ($education->delete()) {
                    $deletedCount++;
                }
            }

            // Clean up logo files that are not referenced by any remaining education record
            $uniqueLogos = array_unique(array_filter($logosToDelete));
            foreach ($uniqueLogos as $logoPath) {
                $stillUsed = Education::where('institution_logo_path', $logoPath)->exists();
                if (!$stillUsed) {
                    $this->deleteLogoSafely($logoPath);
                }
            }

            return $deletedCount;
        });
    }

    /**
     * Store uploaded institution logo into public/uploads/educations.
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

        $fileName = 'edu_' . Str::random(24) . '.' . $extension;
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
}


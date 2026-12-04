<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProjectService
{
    /**
     * Upload directory relative to public.
     */
    protected string $uploadSubdirectory = 'uploads/projects';

    /**
     * Allowed image extensions.
     *
     * @var array<int, string>
     */
    protected array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

    /*
     * |--------------------------------------------------------------------------
     * | Public Portfolio Query Methods
     * |--------------------------------------------------------------------------
     * | Draft projects are strictly filtered out from all public methods.
     */

    /**
     * Retrieve published projects with optional category filter and pagination.
     */
    public function getPublishedProjects(?string $category = null, int $perPage = 9): LengthAwarePaginator
    {
        return Project::query()
            ->published()
            ->category($category)
            ->ordered()
            ->paginate($perPage);
    }

    /**
     * Retrieve published featured projects for hero/highlight showcase.
     */
    public function getFeaturedProjects(int $limit = 6): Collection
    {
        return Project::query()
            ->published()
            ->featured()
            ->ordered()
            ->take($limit)
            ->get();
    }

    /**
     * Find a published project by slug.
     */
    public function getProjectBySlug(string $slug): ?Project
    {
        return Project::query()
            ->published()
            ->where('slug', $slug)
            ->first();
    }

    /**
     * Get unique categories from published projects.
     *
     * @return array<int, string>
     */
    public function getCategories(): array
    {
        return Project::query()
            ->published()
            ->distinct()
            ->pluck('category')
            ->filter()
            ->values()
            ->all();
    }

    /*
     * |--------------------------------------------------------------------------
     * | Admin Management Methods
     * |--------------------------------------------------------------------------
     */

    /**
     * List projects with search and filter for admin panel.
     *
     * @param  array<string, mixed>  $filters
     */
    public function listProjects(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Project::query();

        // Search by title or description
        if (!empty($filters['search'])) {
            $query->search($filters['search']);
        }

        // Filter by category
        if (!empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        // Filter by published status
        if (isset($filters['is_published']) && $filters['is_published'] !== '' && $filters['is_published'] !== 'all') {
            $isPublished = filter_var($filters['is_published'], FILTER_VALIDATE_BOOLEAN);
            $query->where('is_published', $isPublished);
        }

        // Filter by status (completed, in_progress, discontinued)
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }

        return $query->ordered()->paginate($perPage)->withQueryString();
    }

    /**
     * Create a new project record and store thumbnail if uploaded.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function createProject(array $attributes, ?UploadedFile $thumbnail = null): Project
    {
        // Automatically generate slug if missing
        if (empty($attributes['slug']) && !empty($attributes['title'])) {
            $attributes['slug'] = $this->generateUniqueSlug($attributes['title']);
        } else {
            $attributes['slug'] = Str::slug($attributes['slug']);
        }

        // Normalize technologies array
        if (isset($attributes['technologies'])) {
            $attributes['technologies'] = $this->parseTechnologiesString($attributes['technologies']);
        }

        // Handle thumbnail upload
        if ($thumbnail && $thumbnail->isValid()) {
            $attributes['thumbnail_path'] = $this->storeUploadedImage($thumbnail);
        }

        unset($attributes['thumbnail'], $attributes['remove_thumbnail']);

        return Project::create($attributes);
    }

    /**
     * Update an existing project record and handle thumbnail replacement/removal.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function updateProject(Project $project, array $attributes, ?UploadedFile $newThumbnail = null, bool $removeThumbnail = false): Project
    {
        $oldThumbnailPath = $project->thumbnail_path;
        $newThumbnailPath = null;
        $shouldDeleteOldThumbnail = false;

        // Ensure slug is formatted
        if (!empty($attributes['slug'])) {
            $attributes['slug'] = Str::slug($attributes['slug']);
        }

        // Normalize technologies array
        if (isset($attributes['technologies'])) {
            $attributes['technologies'] = $this->parseTechnologiesString($attributes['technologies']);
        }

        // Handle image updates
        if ($newThumbnail && $newThumbnail->isValid()) {
            $newThumbnailPath = $this->storeUploadedImage($newThumbnail);
            $attributes['thumbnail_path'] = $newThumbnailPath;
            $shouldDeleteOldThumbnail = !empty($oldThumbnailPath);
        } elseif ($removeThumbnail) {
            $attributes['thumbnail_path'] = null;
            $shouldDeleteOldThumbnail = !empty($oldThumbnailPath);
        }

        unset($attributes['thumbnail'], $attributes['remove_thumbnail']);

        $project->update($attributes);

        // Delete old image only after successful database update
        if ($shouldDeleteOldThumbnail && $oldThumbnailPath && $oldThumbnailPath !== $newThumbnailPath) {
            $this->deleteImageSafely($oldThumbnailPath);
        }

        return $project->fresh();
    }

    /**
     * Delete a project and safely remove its thumbnail file.
     */
    public function deleteProject(Project $project): bool
    {
        $thumbnailPath = $project->thumbnail_path;
        $galleryImages = is_array($project->gallery_images) ? $project->gallery_images : [];

        $deleted = $project->delete();

        if ($deleted) {
            if ($thumbnailPath) {
                // Ensure no other project is using the same thumbnail path
                $stillUsed = Project::where('thumbnail_path', $thumbnailPath)->exists();
                if (!$stillUsed) {
                    $this->deleteImageSafely($thumbnailPath);
                }
            }

            foreach ($galleryImages as $galleryPath) {
                if (!empty($galleryPath) && is_string($galleryPath)) {
                    $this->deleteImageSafely($galleryPath);
                }
            }
        }

        return (bool) $deleted;
    }

    /**
     * Bulk delete projects by IDs in a database transaction with file cleanup.
     *
     * @param array<int, int> $ids
     * @return int Number of deleted projects
     */
    public function bulkDeleteProjects(array $ids): int
    {
        if (empty($ids)) {
            return 0;
        }

        return DB::transaction(function () use ($ids) {
            $projects = Project::whereIn('id', $ids)->get();
            $deletedCount = 0;
            $filesToDelete = [];

            foreach ($projects as $project) {
                if ($project->thumbnail_path) {
                    $filesToDelete[] = $project->thumbnail_path;
                }
                if (is_array($project->gallery_images)) {
                    foreach ($project->gallery_images as $gImg) {
                        if (!empty($gImg) && is_string($gImg)) {
                            $filesToDelete[] = $gImg;
                        }
                    }
                }

                if ($project->delete()) {
                    $deletedCount++;
                }
            }

            // Clean up files that are not referenced by any remaining projects
            $uniqueFiles = array_unique(array_filter($filesToDelete));
            foreach ($uniqueFiles as $filePath) {
                $stillReferenced = Project::where('thumbnail_path', $filePath)->exists();
                if (!$stillReferenced) {
                    $this->deleteImageSafely($filePath);
                }
            }

            return $deletedCount;
        });
    }

    /**
     * Parse comma-separated or JSON technologies input into clean, unique tags.
     *
     * @param mixed $techInput
     * @return array<int, string>
     */
    public function parseTechnologiesString(mixed $techInput): array
    {
        return \App\Support\TagParser::parse($techInput);
    }

    /**
     * Store uploaded thumbnail into public/uploads/projects.
     */
    protected function storeUploadedImage(UploadedFile $file): string
    {
        $uploadDir = public_path($this->uploadSubdirectory);

        if (!File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
        if (!in_array($extension, $this->allowedExtensions, true)) {
            $extension = 'jpg';
        }

        $uniqueFilename = 'project_' . Str::random(32) . '.' . $extension;

        $file->move($uploadDir, $uniqueFilename);

        return $this->uploadSubdirectory . '/' . $uniqueFilename;
    }

    /**
     * Safely delete image file without escaping upload directory.
     */
    public function deleteImageSafely(?string $relativePath): void
    {
        if (empty($relativePath)) {
            return;
        }

        $baseUploadDir = realpath(public_path($this->uploadSubdirectory));
        $fullPath = public_path($relativePath);
        $realPath = realpath($fullPath);

        if ($realPath && $baseUploadDir && str_starts_with($realPath, $baseUploadDir)) {
            if (File::exists($realPath) && File::isFile($realPath)) {
                $basename = basename($realPath);
                if (!str_starts_with($basename, '.')) {
                    File::delete($realPath);
                }
            }
        }
    }

    /**
     * Generate unique slug by checking database.
     */
    protected function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (Project::where('slug', $slug)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}

<?php

namespace App\Services;

use App\Models\Profile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProfileService
{
    /**
     * In-memory cache for singleton profile during request lifecycle.
     */
    protected ?Profile $cachedProfile = null;

    /**
     * Relative directory for profile uploads.
     */
    protected string $uploadSubdirectory = 'uploads/profile';

    /**
     * Relative directory for navbar branding uploads.
     */
    protected string $brandingUploadSubdirectory = 'uploads/branding';

    /**
     * Allowed image extensions.
     *
     * @var array<int, string>
     */
    protected array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * Retrieve the singleton profile instance.
     */
    public function getProfile(): Profile
    {
        if ($this->cachedProfile === null) {
            $this->cachedProfile = Profile::getSingleton();
        }

        return $this->cachedProfile;
    }

    /**
     * Update the singleton profile with attributes and optional images.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function updateProfile(
        array $attributes,
        ?UploadedFile $newImage = null,
        bool $removeImage = false
    ): Profile {
        $profile = $this->getProfile();

        // 1. Process Profile Image (Hero & About)
        $oldImagePath = $profile->profile_image_path;
        $newImagePath = null;
        $shouldDeleteOldImage = false;

        if ($newImage && $newImage->isValid()) {
            $newImagePath = $this->storeUploadedImage($newImage);
            $attributes['profile_image_path'] = $newImagePath;
            $shouldDeleteOldImage = ! empty($oldImagePath);
        } elseif ($removeImage) {
            $attributes['profile_image_path'] = null;
            $shouldDeleteOldImage = ! empty($oldImagePath);
        }

        // Exclude auxiliary form flags from Eloquent mass assignment
        unset(
            $attributes['profile_image'],
            $attributes['remove_profile_image']
        );

        // Update database record
        $profile->update($attributes);

        // Delete old assets safely only AFTER database update succeeds
        if ($shouldDeleteOldImage && $oldImagePath && $oldImagePath !== $newImagePath) {
            $this->deleteImageSafely($oldImagePath);
        }

        // Refresh cached instance
        $this->cachedProfile = $profile->fresh();

        return $this->cachedProfile;
    }

    /**
     * Safely store an uploaded profile image and return the relative path.
     */
    protected function storeUploadedImage(UploadedFile $file): string
    {
        $uploadDir = public_path($this->uploadSubdirectory);

        if (! File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        // Determine safe extension based on MIME / guess
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
        if (! in_array($extension, $this->allowedExtensions, true)) {
            $extension = 'jpg';
        }

        // Generate unique cryptographically secure filename
        $uniqueFilename = 'profile_' . Str::random(32) . '.' . $extension;

        // Move to public upload directory (InfinityFree shared hosting compatible)
        $file->move($uploadDir, $uniqueFilename);

        return $this->uploadSubdirectory . '/' . $uniqueFilename;
    }

    /**
     * Safely store an uploaded navbar branding logo and return relative path.
     */
    protected function storeUploadedNavbarLogo(UploadedFile $file): string
    {
        $uploadDir = public_path($this->brandingUploadSubdirectory);

        if (! File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        // Determine safe extension based on MIME / guess
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
        if (! in_array($extension, $this->allowedExtensions, true)) {
            $extension = 'png';
        }

        // Generate unique cryptographically secure filename
        $uniqueFilename = 'logo_' . Str::random(32) . '.' . $extension;

        // Move to public upload directory (InfinityFree shared hosting compatible)
        $file->move($uploadDir, $uniqueFilename);

        return $this->brandingUploadSubdirectory . '/' . $uniqueFilename;
    }

    /**
     * Safely delete an image file, ensuring no traversal outside the uploads directory.
     */
    public function deleteImageSafely(?string $relativePath): void
    {
        if (empty($relativePath)) {
            return;
        }

        $baseUploadDir = realpath(public_path('uploads'));
        $fullPath = public_path($relativePath);
        $realPath = realpath($fullPath);

        // Ensure realPath is resolved, exists, is a file, and starts strictly with baseUploadDir
        if ($realPath && $baseUploadDir && str_starts_with($realPath, $baseUploadDir)) {
            if (File::exists($realPath) && File::isFile($realPath)) {
                // Ensure we never delete .htaccess or index files
                $basename = basename($realPath);
                if (! str_starts_with($basename, '.')) {
                    File::delete($realPath);
                }
            }
        }
    }

    /**
     * Clear in-memory cached instance (useful for tests).
     */
    public function clearCache(): void
    {
        $this->cachedProfile = null;
    }
}

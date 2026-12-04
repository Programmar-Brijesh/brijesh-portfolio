<?php

namespace App\Services;

use App\Models\WebsiteSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class WebsiteSettingService
{
    /**
     * Relative directory for branding uploads.
     */
    protected string $brandingUploadSubdirectory = 'uploads/branding';

    /**
     * Allowed extensions for logo images.
     *
     * @var list<string>
     */
    protected array $allowedLogoExtensions = ['png', 'jpg', 'jpeg', 'webp'];

    /**
     * Allowed extensions for favicons.
     *
     * @var list<string>
     */
    protected array $allowedFaviconExtensions = ['ico', 'png', 'webp'];

    /**
     * Get or initialize the singleton WebsiteSetting instance.
     */
    public function getSettings(): WebsiteSetting
    {
        return WebsiteSetting::getSingleton();
    }

    /**
     * Update website configuration settings and manage file uploads.
     *
     * @param array<string, mixed> $data
     */
    public function updateSettings(
        array $data,
        ?UploadedFile $navbarLogo = null,
        bool $removeNavbarLogo = false,
        ?UploadedFile $favicon = null,
        bool $removeFavicon = false,
        ?UploadedFile $footerLogo = null,
        bool $removeFooterLogo = false
    ): WebsiteSetting {
        $settings = $this->getSettings();

        // 1. Update text attributes
        if (array_key_exists('website_name', $data)) {
            $settings->website_name = $data['website_name'];
        }
        if (array_key_exists('navbar_brand_text', $data)) {
            $settings->navbar_brand_text = $data['navbar_brand_text'];
        }
        if (array_key_exists('footer_brand_text', $data)) {
            $settings->footer_brand_text = $data['footer_brand_text'];
        }

        $oldFilesToDelete = [];

        // 2. Navbar Logo Handling
        if ($removeNavbarLogo) {
            if ($settings->navbar_logo_path) {
                $oldFilesToDelete[] = $settings->navbar_logo_path;
            }
            $settings->navbar_logo_path = null;
        } elseif ($navbarLogo) {
            if ($settings->navbar_logo_path) {
                $oldFilesToDelete[] = $settings->navbar_logo_path;
            }
            $settings->navbar_logo_path = $this->storeUploadedLogo($navbarLogo, 'nav_logo_');
        }

        // 3. Browser Favicon Handling
        if ($removeFavicon) {
            if ($settings->favicon_path) {
                $oldFilesToDelete[] = $settings->favicon_path;
            }
            $settings->favicon_path = null;
        } elseif ($favicon) {
            if ($settings->favicon_path) {
                $oldFilesToDelete[] = $settings->favicon_path;
            }
            $settings->favicon_path = $this->storeUploadedFavicon($favicon);
        }

        // 4. Footer Logo Handling
        if ($removeFooterLogo) {
            if ($settings->footer_logo_path) {
                $oldFilesToDelete[] = $settings->footer_logo_path;
            }
            $settings->footer_logo_path = null;
        } elseif ($footerLogo) {
            if ($settings->footer_logo_path) {
                $oldFilesToDelete[] = $settings->footer_logo_path;
            }
            $settings->footer_logo_path = $this->storeUploadedLogo($footerLogo, 'footer_logo_');
        }

        // 5. Persist to Database first
        $settings->save();

        // 6. Delete old files ONLY after successful database update
        foreach ($oldFilesToDelete as $oldRelativePath) {
            $this->deleteBrandingFileSafely($oldRelativePath);
        }

        return $settings;
    }

    /**
     * Store an uploaded logo image and return relative path.
     */
    protected function storeUploadedLogo(UploadedFile $file, string $prefix = 'logo_'): string
    {
        $uploadDir = public_path($this->brandingUploadSubdirectory);

        if (! File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
        if (! in_array($extension, $this->allowedLogoExtensions, true)) {
            $extension = 'png';
        }

        $uniqueFilename = $prefix . Str::random(32) . '.' . $extension;
        $file->move($uploadDir, $uniqueFilename);

        return $this->brandingUploadSubdirectory . '/' . $uniqueFilename;
    }

    /**
     * Store an uploaded favicon and return relative path.
     */
    protected function storeUploadedFavicon(UploadedFile $file): string
    {
        $uploadDir = public_path($this->brandingUploadSubdirectory);

        if (! File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension());
        if (! in_array($extension, $this->allowedFaviconExtensions, true)) {
            $extension = 'ico';
        }

        $uniqueFilename = 'favicon_' . Str::random(32) . '.' . $extension;
        $file->move($uploadDir, $uniqueFilename);

        return $this->brandingUploadSubdirectory . '/' . $uniqueFilename;
    }

    /**
     * Safely delete a branding file ensuring no traversal outside the uploads directory.
     */
    public function deleteBrandingFileSafely(?string $relativePath): void
    {
        if (empty($relativePath)) {
            return;
        }

        $baseUploadDir = realpath(public_path('uploads'));
        $fullPath = public_path($relativePath);
        $realPath = realpath($fullPath);

        if ($realPath && $baseUploadDir && str_starts_with($realPath, $baseUploadDir)) {
            if (is_file($realPath) && file_exists($realPath)) {
                File::delete($realPath);
            }
        }
    }
}


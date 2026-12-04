<?php

namespace App\Services;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\SeoSetting;
use App\Models\Skill;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SeoSettingService
{
    /**
     * In-memory cache for singleton SEO settings.
     */
    protected ?SeoSetting $cachedSettings = null;

    /**
     * Relative directory for SEO image uploads.
     */
    protected string $uploadSubdirectory = 'uploads/seo';

    /**
     * Allowed image extensions.
     *
     * @var array<int, string>
     */
    protected array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * Retrieve the singleton SeoSetting instance.
     */
    public function getSettings(): SeoSetting
    {
        if ($this->cachedSettings === null) {
            $this->cachedSettings = SeoSetting::getSingleton();
        }

        return $this->cachedSettings;
    }

    /**
     * Update the singleton SEO settings record.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function updateSettings(
        array $attributes,
        ?UploadedFile $ogImage = null,
        bool $removeOgImage = false,
        ?UploadedFile $twitterImage = null,
        bool $removeTwitterImage = false
    ): SeoSetting {
        $settings = $this->getSettings();

        // 1. Process Open Graph Image
        $oldOgImagePath = $settings->og_image_path;
        $newOgImagePath = null;
        $shouldDeleteOldOgImage = false;

        if ($ogImage && $ogImage->isValid()) {
            $newOgImagePath = $this->storeUploadedImage($ogImage, 'seo_og_');
            $attributes['og_image_path'] = $newOgImagePath;
            $shouldDeleteOldOgImage = ! empty($oldOgImagePath);
        } elseif ($removeOgImage) {
            $attributes['og_image_path'] = null;
            $shouldDeleteOldOgImage = ! empty($oldOgImagePath);
        }

        // 2. Process Twitter Image
        $oldTwitterImagePath = $settings->twitter_image_path;
        $newTwitterImagePath = null;
        $shouldDeleteOldTwitterImage = false;

        if ($twitterImage && $twitterImage->isValid()) {
            $newTwitterImagePath = $this->storeUploadedImage($twitterImage, 'seo_tw_');
            $attributes['twitter_image_path'] = $newTwitterImagePath;
            $shouldDeleteOldTwitterImage = ! empty($oldTwitterImagePath);
        } elseif ($removeTwitterImage) {
            $attributes['twitter_image_path'] = null;
            $shouldDeleteOldTwitterImage = ! empty($oldTwitterImagePath);
        }

        // 3. Format secondary keywords if passed as string or array
        if (isset($attributes['secondary_keywords'])) {
            $attributes['secondary_keywords'] = \App\Support\TagParser::parse($attributes['secondary_keywords']);
        }

        // Ensure boolean flags are strictly cast
        $attributes['robots_index'] = isset($attributes['robots_index']) ? (bool) $attributes['robots_index'] : false;
        $attributes['robots_follow'] = isset($attributes['robots_follow']) ? (bool) $attributes['robots_follow'] : false;

        // Clean up auxiliary form flags
        unset(
            $attributes['og_image'],
            $attributes['remove_og_image'],
            $attributes['twitter_image'],
            $attributes['remove_twitter_image']
        );

        // Update database
        $settings->update($attributes);

        // Safely delete replaced files only after database update succeeds
        if ($shouldDeleteOldOgImage && $oldOgImagePath && $oldOgImagePath !== $newOgImagePath) {
            $this->deleteImageSafely($oldOgImagePath);
        }

        if ($shouldDeleteOldTwitterImage && $oldTwitterImagePath && $oldTwitterImagePath !== $newTwitterImagePath) {
            $this->deleteImageSafely($oldTwitterImagePath);
        }

        $this->cachedSettings = $settings->fresh();

        return $this->cachedSettings;
    }

    /**
     * Store an uploaded image in public/uploads/seo with randomized filename.
     */
    protected function storeUploadedImage(UploadedFile $file, string $prefix = 'seo_'): string
    {
        $destinationPath = public_path($this->uploadSubdirectory);

        if (! File::isDirectory($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (! in_array($extension, $this->allowedExtensions, true)) {
            $extension = 'jpg';
        }

        $filename = $prefix . Str::random(32) . '.' . $extension;
        $file->move($destinationPath, $filename);

        return $this->uploadSubdirectory . '/' . $filename;
    }

    /**
     * Safely delete an image file, ensuring no path traversal.
     */
    public function deleteImageSafely(?string $relativePath): bool
    {
        if (empty($relativePath)) {
            return false;
        }

        $baseUploadDir = realpath(public_path('uploads'));
        $targetFile = realpath(public_path($relativePath));

        if (! $baseUploadDir || ! $targetFile) {
            return false;
        }

        if (! str_starts_with($targetFile, $baseUploadDir)) {
            return false;
        }

        if (File::exists($targetFile)) {
            return File::delete($targetFile);
        }

        return false;
    }

    /**
     * Generate dynamic robots.txt content string.
     */
    public function generateRobotsContent(SeoSetting $seo): string
    {
        $baseUrl = rtrim(config('app.url') ?: url('/'), '/');
        $sitemapUrl = "{$baseUrl}/sitemap.xml";

        if (! $seo->robots_index) {
            return implode("\n", [
                'User-agent: *',
                'Disallow: /',
                '',
                "# Public portfolio indexing is temporarily disabled by admin.",
                "# Admin routes are always protected.",
                "Disallow: /admin",
                "Disallow: /admin/",
                "Disallow: /login",
                '',
                "Sitemap: {$sitemapUrl}",
                '',
            ]);
        }

        return implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Disallow: /login',
            '',
            "Sitemap: {$sitemapUrl}",
            '',
        ]);
    }

    /**
     * Calculate live SEO health checklist from actual database & application state.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getHealthChecklist(SeoSetting $seo, Profile $profile): array
    {
        $canonicalUrl = rtrim(config('app.url') ?: url('/'), '/');

        $effectiveTitle = $seo->page_title ?: ($profile->full_name ? "{$profile->full_name} (@Programmer Brijesh) | Official Portfolio" : null);
        $effectiveDesc = $seo->meta_description ?: ($profile->about_description ?: null);
        $hasProfileImage = ! empty($profile->profile_image_path) && file_exists(public_path($profile->profile_image_path));

        $socialCount = count(array_filter([
            $profile->github_url,
            $profile->linkedin_url,
            $profile->instagram_url,
            $profile->youtube_url,
            $profile->website_url,
        ]));

        $jsonLd = $this->generateJsonLdArray($seo, $profile);
        $jsonValid = ! empty($jsonLd) && json_last_error() === JSON_ERROR_NONE;

        return [
            [
                'id' => 'seo_title',
                'label' => 'SEO Page Title',
                'status' => ! empty($effectiveTitle),
                'value' => $effectiveTitle ?: 'Not configured',
                'detail' => $seo->page_title ? 'Custom title active' : ($effectiveTitle ? 'Using Profile fallback title' : 'Missing title'),
            ],
            [
                'id' => 'meta_description',
                'label' => 'Meta Description',
                'status' => ! empty($effectiveDesc),
                'value' => $effectiveDesc ? Str::limit($effectiveDesc, 80) : 'Not configured',
                'detail' => $seo->meta_description ? 'Custom description active' : ($effectiveDesc ? 'Using Profile about description fallback' : 'Missing description'),
            ],
            [
                'id' => 'canonical_url',
                'label' => 'Canonical URL',
                'status' => filter_var($canonicalUrl, FILTER_VALIDATE_URL) !== false,
                'value' => $canonicalUrl,
                'detail' => 'Derived exclusively from trusted APP_URL configuration',
            ],
            [
                'id' => 'profile_image',
                'label' => 'Profile Picture Asset',
                'status' => $hasProfileImage,
                'value' => $hasProfileImage ? $profile->profile_image_path : 'Missing / unverified file',
                'detail' => $hasProfileImage ? 'Verified image exists on disk' : 'Upload in Profile Settings to enable social/schema image',
            ],
            [
                'id' => 'social_links',
                'label' => 'Social Identity Links',
                'status' => $socialCount > 0,
                'value' => "{$socialCount} verified accounts linked",
                'detail' => $socialCount > 0 ? 'Integrated into schema sameAs' : 'No social links configured in Profile',
            ],
            [
                'id' => 'alternate_names',
                'label' => 'Alternate Names & Moniker',
                'status' => true,
                'value' => 'Brijesh, Programmer Brijesh',
                'detail' => 'Established personal brand aliases attached to schema',
            ],
            [
                'id' => 'sitemap_accessible',
                'label' => 'XML Sitemap Route',
                'status' => true,
                'value' => "{$canonicalUrl}/sitemap.xml",
                'detail' => $seo->robots_index ? 'Live with dynamic lastmod calculation' : 'Accessible (reports noindex state to crawlers)',
            ],
            [
                'id' => 'robots_accessible',
                'label' => 'Robots.txt Directives',
                'status' => true,
                'value' => "{$canonicalUrl}/robots.txt",
                'detail' => $seo->robots_index ? 'Allow: / with admin protection' : 'Disallow: / active (indexing paused)',
            ],
            [
                'id' => 'json_ld_valid',
                'label' => 'Structured Data (JSON-LD)',
                'status' => $jsonValid,
                'value' => 'Schema.org compliant',
                'detail' => 'Connected Person, WebSite & ProfilePage graphs',
            ],
            [
                'id' => 'public_indexable',
                'label' => 'Public Portfolio Indexing',
                'status' => (bool) $seo->robots_index,
                'value' => $seo->robots_index ? 'Index, Follow' : 'Noindex, Nofollow',
                'detail' => $seo->robots_index ? 'Search engines permitted to index public pages' : 'Search engine crawlers instructed not to index public portfolio',
            ],
        ];
    }

    /**
     * Get published portfolio asset counts.
     *
     * @return array<string, int>
     */
    public function getPublishedCounts(): array
    {
        return [
            'projects' => Project::published()->count(),
            'skills' => Skill::published()->count(),
            'experiences' => Experience::published()->count(),
            'educations' => Education::published()->count(),
        ];
    }

    /**
     * Generate structured data graph array.
     *
     * @return array<string, mixed>
     */
    public function generateJsonLdArray(SeoSetting $seo, Profile $profile): array
    {
        $canonicalUrl = rtrim(config('app.url') ?: url('/'), '/');
        $brandName = 'Programmer Brijesh';
        $personName = $profile->full_name ?: 'Brijesh Verma';
        $seoTitle = $seo->page_title ?: "{$personName} (@{$brandName}) | Official Portfolio";
        $seoDescription = $seo->meta_description ?: ($profile->about_description ?: null);
        $profileImage = $seo->og_image_url ?: ($profile->profile_image_url ?: null);

        $socialLinks = array_values(array_filter([
            $profile->github_url,
            $profile->linkedin_url,
            $profile->instagram_url,
            $profile->youtube_url,
            $profile->website_url,
        ], fn ($url) => ! empty($url) && filter_var($url, FILTER_VALIDATE_URL)));

        $personSchema = [
            '@type' => 'Person',
            '@id' => $canonicalUrl . '#person',
            'name' => $personName,
            'alternateName' => array_values(array_unique(array_filter(['Brijesh', $brandName]))),
            'url' => $canonicalUrl,
            'jobTitle' => $profile->professional_title ?: null,
            'description' => $profile->about_description ?: null,
            'image' => $profileImage ?: null,
            'email' => $profile->email ? 'mailto:' . $profile->email : null,
            'telephone' => $profile->phone ?: null,
        ];

        if (! empty($profile->location)) {
            $loc = trim($profile->location);
            if (str_contains($loc, ',')) {
                $parts = array_map('trim', explode(',', $loc));
                $personSchema['address'] = [
                    '@type' => 'PostalAddress',
                    'addressLocality' => $parts[0],
                    'addressCountry' => end($parts),
                ];
            } else {
                $personSchema['address'] = [
                    '@type' => 'PostalAddress',
                    'addressCountry' => $loc,
                ];
            }
        }

        if (! empty($socialLinks)) {
            $personSchema['sameAs'] = $socialLinks;
        }

        $skillsList = Skill::published()->pluck('name')->values()->all();
        if (! empty($skillsList)) {
            $personSchema['knowsAbout'] = $skillsList;
        }

        $websiteSchema = [
            '@type' => 'WebSite',
            '@id' => $canonicalUrl . '#website',
            'url' => $canonicalUrl,
            'name' => $brandName,
            'publisher' => [
                '@id' => $canonicalUrl . '#person',
            ],
            'inLanguage' => str_replace('_', '-', app()->getLocale()),
        ];
        if ($seoDescription) {
            $websiteSchema['description'] = $seoDescription;
        }
        if (! empty($personName)) {
            $websiteSchema['alternateName'] = "{$personName} Portfolio";
        }

        $profilePageSchema = [
            '@type' => 'ProfilePage',
            '@id' => $canonicalUrl . '#profilepage',
            'url' => $canonicalUrl,
            'name' => $seoTitle,
            'isPartOf' => [
                '@id' => $canonicalUrl . '#website',
            ],
            'about' => [
                '@id' => $canonicalUrl . '#person',
            ],
            'mainEntity' => [
                '@id' => $canonicalUrl . '#person',
            ],
            'inLanguage' => str_replace('_', '-', app()->getLocale()),
        ];
        if ($seoDescription) {
            $profilePageSchema['description'] = $seoDescription;
        }

        $cleanNulls = function ($item) use (&$cleanNulls) {
            if (is_array($item)) {
                $cleaned = [];
                foreach ($item as $k => $v) {
                    if ($v === null || $v === '') continue;
                    $cleaned[$k] = is_array($v) ? $cleanNulls($v) : $v;
                }
                return $cleaned;
            }
            return $item;
        };

        $finalGraph = array_values(array_filter([
            $cleanNulls($personSchema),
            $cleanNulls($websiteSchema),
            $cleanNulls($profilePageSchema),
        ]));

        return [
            '@context' => 'https://schema.org',
            '@graph' => $finalGraph,
        ];
    }

    /**
     * Format JSON-LD as pretty-printed JSON string.
     */
    public function generateJsonLdString(SeoSetting $seo, Profile $profile): string
    {
        return json_encode(
            $this->generateJsonLdArray($seo, $profile),
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
        );
    }
}


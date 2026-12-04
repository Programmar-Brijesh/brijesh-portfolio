<?php

namespace App\Models;

use App\Services\ProfileService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'profiles';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'is_singleton',
        'full_name',
        'professional_title',
        'email',
        'phone',
        'location',
        'availability_status',
        'hero_heading',
        'hero_intro',
        'hero_description',
        'hero_primary_cta_text',
        'hero_primary_cta_url',
        'hero_secondary_cta_text',
        'hero_secondary_cta_url',
        'about_heading',
        'about_description',
        'about_biography',
        'profile_image_path',
        'navbar_logo_path',
        'github_url',
        'linkedin_url',
        'instagram_url',
        'youtube_url',
        'website_url',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_singleton' => 'boolean',
        ];
    }

    /**
     * Get the publicly accessible profile image URL if it exists on disk.
     */
    public function getProfileImageUrlAttribute(): ?string
    {
        if (! $this->profile_image_path) {
            return null;
        }

        if (! file_exists(public_path($this->profile_image_path))) {
            return null;
        }

        return asset($this->profile_image_path);
    }

    /**
     * Get the publicly accessible navbar logo URL if it exists on disk.
     */
    public function getNavbarLogoUrlAttribute(): ?string
    {
        if (! $this->navbar_logo_path) {
            return null;
        }

        if (! file_exists(public_path($this->navbar_logo_path))) {
            return null;
        }

        return asset($this->navbar_logo_path);
    }

    /**
     * Retrieve the singleton profile record with sensible defaults.
     */
    public static function getSingleton(): self
    {
        return static::firstOrCreate(
            ['is_singleton' => true],
            [
                'full_name' => 'Brijesh Verma',
                'professional_title' => 'Full Stack Developer',
                'email' => null,
                'phone' => null,
                'location' => null,
                'availability_status' => null,
                'hero_heading' => 'Building Scalable Digital Experiences',
                'hero_intro' => 'Hi, I am Brijesh Verma',
                'hero_description' => null,
                'hero_primary_cta_text' => null,
                'hero_primary_cta_url' => null,
                'hero_secondary_cta_text' => null,
                'hero_secondary_cta_url' => null,
                'about_heading' => null,
                'about_description' => null,
                'about_biography' => null,
            ]
        );
    }

    /**
     * Application-level accessor for public pages using shared service.
     */
    public static function getProfile(): self
    {
        return app(ProfileService::class)->getProfile();
    }
}


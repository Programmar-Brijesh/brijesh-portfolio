<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'website_settings';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'is_singleton',
        'website_name',
        'navbar_brand_text',
        'navbar_logo_path',
        'favicon_path',
        'footer_logo_path',
        'footer_brand_text',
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
     * Get the publicly accessible browser favicon URL if it exists on disk.
     */
    public function getFaviconUrlAttribute(): ?string
    {
        if (! $this->favicon_path) {
            return null;
        }

        if (! file_exists(public_path($this->favicon_path))) {
            return null;
        }

        return asset($this->favicon_path);
    }

    /**
     * Get the publicly accessible footer logo URL if it exists on disk.
     */
    public function getFooterLogoUrlAttribute(): ?string
    {
        if (! $this->footer_logo_path) {
            return null;
        }

        if (! file_exists(public_path($this->footer_logo_path))) {
            return null;
        }

        return asset($this->footer_logo_path);
    }

    /**
     * Retrieve or create the singleton website settings record.
     */
    public static function getSingleton(): self
    {
        return static::firstOrCreate(
            ['is_singleton' => true],
            [
                'website_name' => 'Programmer Brijesh',
                'navbar_brand_text' => 'PROGRAMMER BRIJESH',
                'navbar_logo_path' => null,
                'favicon_path' => null,
                'footer_logo_path' => null,
                'footer_brand_text' => 'PROGRAMMER BRIJESH',
            ]
        );
    }
}


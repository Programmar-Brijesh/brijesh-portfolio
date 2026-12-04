<?php

namespace App\Models;

use App\Support\TagParser;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeoSetting extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'seo_settings';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'is_singleton',
        'page_title',
        'meta_description',
        'focus_keyword',
        'secondary_keywords',
        'robots_index',
        'robots_follow',
        'og_title',
        'og_description',
        'og_image_path',
        'twitter_card',
        'twitter_title',
        'twitter_description',
        'twitter_image_path',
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
            'robots_index' => 'boolean',
            'robots_follow' => 'boolean',
        ];
    }

    /**
     * Get and set the secondary keywords attribute as a clean, normalized, individual tag list.
     */
    protected function secondaryKeywords(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => TagParser::parse($value),
            set: fn ($value) => json_encode(TagParser::parse($value)),
        );
    }

    /**
     * Get the publicly accessible Open Graph image URL if it exists on disk.
     */
    public function getOgImageUrlAttribute(): ?string
    {
        if (! $this->og_image_path) {
            return null;
        }

        if (! file_exists(public_path($this->og_image_path))) {
            return null;
        }

        return asset($this->og_image_path);
    }

    /**
     * Get the publicly accessible Twitter Card image URL if it exists on disk.
     */
    public function getTwitterImageUrlAttribute(): ?string
    {
        if (! $this->twitter_image_path) {
            return null;
        }

        if (! file_exists(public_path($this->twitter_image_path))) {
            return null;
        }

        return asset($this->twitter_image_path);
    }

    /**
     * Retrieve or create the singleton SEO settings record.
     */
    public static function getSingleton(): self
    {
        return static::firstOrCreate(
            ['is_singleton' => true],
            [
                'page_title' => null,
                'meta_description' => null,
                'focus_keyword' => null,
                'secondary_keywords' => null,
                'robots_index' => true,
                'robots_follow' => true,
                'og_title' => null,
                'og_description' => null,
                'og_image_path' => null,
                'twitter_card' => 'summary_large_image',
                'twitter_title' => null,
                'twitter_description' => null,
                'twitter_image_path' => null,
            ]
        );
    }
}


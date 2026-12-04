<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Personal Information
            'full_name' => ['required', 'string', 'max:255'],
            'professional_title' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'location' => ['nullable', 'string', 'max:255'],
            'availability_status' => ['required', 'string', 'max:255'],

            // Hero Section
            'hero_heading' => ['required', 'string', 'max:255'],
            'hero_intro' => ['required', 'string', 'max:255'],
            'hero_description' => ['nullable', 'string', 'max:2000'],
            'hero_primary_cta_text' => ['nullable', 'string', 'max:100'],
            'hero_primary_cta_url' => ['nullable', 'string', 'max:500'],
            'hero_secondary_cta_text' => ['nullable', 'string', 'max:100'],
            'hero_secondary_cta_url' => ['nullable', 'string', 'max:500'],

            // About Section
            'about_heading' => ['required', 'string', 'max:255'],
            'about_description' => ['required', 'string', 'max:5000'],
            'about_biography' => ['nullable', 'string', 'max:5000'],

            // Profile Image
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'remove_profile_image' => ['nullable', 'boolean'],

            // Social Links (Optional, must be valid URLs if present)
            'github_url' => ['nullable', 'url', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:255'],
        ];
    }

    /**
     * Custom attribute names for validation messages.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'full_name' => 'full name',
            'professional_title' => 'professional title',
            'availability_status' => 'availability status',
            'hero_heading' => 'hero heading',
            'hero_intro' => 'hero introduction',
            'about_heading' => 'about heading',
            'about_description' => 'about description',
            'profile_image' => 'profile image',
            'github_url' => 'GitHub URL',
            'linkedin_url' => 'LinkedIn URL',
            'instagram_url' => 'Instagram URL',
            'youtube_url' => 'YouTube URL',
            'website_url' => 'website URL',
        ];
    }
}


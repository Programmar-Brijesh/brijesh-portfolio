<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class WebsiteSettingUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->is_admin;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'website_name' => ['required', 'string', 'max:255'],
            'navbar_brand_text' => ['required', 'string', 'max:255'],
            'footer_brand_text' => ['nullable', 'string', 'max:255'],
            'navbar_logo' => ['nullable', 'file', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'remove_navbar_logo' => ['nullable', 'boolean'],
            'favicon' => ['nullable', 'file', 'mimes:ico,png,webp', 'max:2048'],
            'remove_favicon' => ['nullable', 'boolean'],
            'footer_logo' => ['nullable', 'file', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'remove_footer_logo' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'website_name.required' => 'The website name is required.',
            'navbar_brand_text.required' => 'The navbar brand text is required.',
            'navbar_logo.image' => 'The navbar logo must be a valid image.',
            'navbar_logo.mimes' => 'The navbar logo must be a PNG, JPG, JPEG, or WebP file.',
            'navbar_logo.max' => 'The navbar logo must not exceed 2 MB.',
            'favicon.mimes' => 'The browser favicon must be an ICO, PNG, or WebP file.',
            'favicon.max' => 'The browser favicon must not exceed 2 MB.',
            'footer_logo.image' => 'The footer logo must be a valid image.',
            'footer_logo.mimes' => 'The footer logo must be a PNG, JPG, JPEG, or WebP file.',
            'footer_logo.max' => 'The footer logo must not exceed 2 MB.',
        ];
    }
}


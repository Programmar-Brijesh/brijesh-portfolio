<?php

namespace App\Http\Requests\Admin;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectUpdateRequest extends FormRequest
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
        $projectParam = $this->route('project');
        $projectId = $projectParam instanceof Project ? $projectParam->id : $projectParam;

        return [
            // Basic Information
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('projects', 'slug')->ignore($projectId),
            ],
            'short_description' => ['required', 'string', 'max:500'],
            'full_description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'status' => ['required', 'string', 'in:completed,in_progress,discontinued'],

            // Visuals
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'remove_thumbnail' => ['nullable', 'boolean'],

            // Technology Stack
            'technologies' => ['nullable'],

            // Links
            'live_demo_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'documentation_url' => ['nullable', 'url', 'max:255'],

            // Display Settings
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'start_date' => ['nullable', 'date'],
            'completion_date' => ['nullable', 'date'],
        ];
    }

    /**
     * Prepare data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_featured' => $this->boolean('is_featured'),
            'is_published' => $this->boolean('is_published'),
            'display_order' => $this->input('display_order') !== null ? (int) $this->input('display_order') : 0,
        ]);
    }
}


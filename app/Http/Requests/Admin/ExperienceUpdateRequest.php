<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ExperienceUpdateRequest extends FormRequest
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
            'job_title' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'employment_type' => ['required', 'string', 'in:Full-time,Part-time,Internship,Freelance,Contract,Other'],
            'work_location' => ['nullable', 'string', 'max:255'],
            'work_mode' => ['required', 'string', 'in:On-site,Remote,Hybrid,Other'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'detailed_responsibilities' => ['nullable', 'string'],
            'technologies' => ['nullable'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_current' => ['nullable', 'boolean'],
            'company_website' => ['nullable', 'url', 'max:255'],
            'company_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Prepare data for validation.
     */
    protected function prepareForValidation(): void
    {
        $isCurrent = $this->boolean('is_current');

        $this->merge([
            'is_current' => $isCurrent,
            'end_date' => $isCurrent ? null : $this->input('end_date'),
            'remove_logo' => $this->boolean('remove_logo'),
            'is_featured' => $this->boolean('is_featured'),
            'is_published' => $this->boolean('is_published'),
            'display_order' => $this->input('display_order') !== null && $this->input('display_order') !== ''
                ? (int) $this->input('display_order')
                : 0,
        ]);
    }
}


<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SkillStoreRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'proficiency_level' => ['required', 'string', 'in:Beginner,Intermediate,Advanced,Expert'],
            'proficiency_percentage' => ['required', 'integer', 'min:0', 'max:100'],
            'icon_name' => ['nullable', 'string', 'max:100'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'years_of_experience' => ['nullable', 'numeric', 'min:0', 'max:99'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    /**
     * Prepare data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'category' => trim((string) $this->input('category')),
            'is_featured' => $this->boolean('is_featured'),
            'is_published' => $this->boolean('is_published', true),
            'display_order' => $this->input('display_order') !== null && $this->input('display_order') !== ''
                ? (int) $this->input('display_order')
                : 0,
        ]);
    }
}

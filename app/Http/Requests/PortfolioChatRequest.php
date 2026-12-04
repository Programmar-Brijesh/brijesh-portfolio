<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PortfolioChatRequest extends FormRequest
{
    /**
     * Public portfolio visitors can query the AI assistant.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validate incoming chat payload with strict bounds.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'min:1', 'max:2000'],
            'portfolioContext' => ['nullable', 'string', 'max:25000'],
            'history' => ['nullable', 'array', 'max:12'],
            'history.*.role' => ['required_with:history', 'string', 'in:user,assistant,model'],
            'history.*.content' => ['required_with:history', 'string', 'min:1', 'max:2000'],
        ];
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'message.required' => 'Please enter a message before sending.',
            'message.max' => 'Your message is too long. Please keep it under 2,000 characters.',
            'portfolioContext.max' => 'Portfolio context exceeds the allowed size limit.',
            'history.max' => 'Conversation history limit exceeded.',
        ];
    }
}

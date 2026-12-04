<?php

namespace App\Http\Requests;

use App\Rules\TurnstileRule;
use Illuminate\Foundation\Http\FormRequest;

class ContactStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:5000'],
            '_hp_website' => ['prohibited'], // Honeypot field must remain empty
            'cf-turnstile-response' => ['required', 'string', new TurnstileRule()],
        ];
    }

    /**
     * Custom validation messages for accessible UX.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your full name.',
            'name.max' => 'Your name may not exceed 100 characters.',
            'email.required' => 'Please enter a valid email address so I can reply.',
            'email.email' => 'Please enter a valid, deliverable email address.',
            'email.max' => 'Your email address may not exceed 255 characters.',
            'subject.required' => 'Please provide a subject for your inquiry.',
            'subject.max' => 'The subject may not exceed 200 characters.',
            'message.required' => 'Please write your message.',
            'message.max' => 'Your message may not exceed 5000 characters.',
            '_hp_website.prohibited' => 'Spam bot submission detected and rejected.',
            'cf-turnstile-response.required' => 'Please complete the security verification challenge.',
            'cf-turnstile-response.string' => 'Invalid security verification challenge response.',
        ];
    }
}


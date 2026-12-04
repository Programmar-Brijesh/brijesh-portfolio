<?php

namespace App\Rules;

use App\Services\TurnstileService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class TurnstileRule implements ValidationRule
{
    /**
     * @var TurnstileService
     */
    protected TurnstileService $turnstileService;

    public function __construct(?TurnstileService $turnstileService = null)
    {
        $this->turnstileService = $turnstileService ?? app(TurnstileService::class);
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (empty($value) || ! is_string($value)) {
            $fail('Please complete the security verification challenge.');
            return;
        }

        $ip = request()->ip();

        if (! $this->turnstileService->verify($value, $ip)) {
            $fail('Security verification failed. Please refresh and try again.');
        }
    }
}


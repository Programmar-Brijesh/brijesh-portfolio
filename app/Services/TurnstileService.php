<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class TurnstileService
{
    /**
     * Cloudflare Turnstile Siteverify API endpoint.
     */
    public const VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    /**
     * @var string|null
     */
    protected ?string $secretKey;

    /**
     * @var string|null
     */
    protected ?string $siteKey;

    public function __construct(?string $secretKey = null, ?string $siteKey = null, bool $useConfigFallback = true)
    {
        if ($secretKey !== null) {
            $this->secretKey = $secretKey;
        } elseif ($useConfigFallback) {
            $this->secretKey = config('services.turnstile.secret_key');
        } else {
            $this->secretKey = null;
        }

        if ($siteKey !== null) {
            $this->siteKey = $siteKey;
        } elseif ($useConfigFallback) {
            $this->siteKey = config('services.turnstile.site_key');
        } else {
            $this->siteKey = null;
        }
    }

    /**
     * Get the configured Turnstile Site Key for client rendering.
     */
    public function getSiteKey(): ?string
    {
        return $this->siteKey;
    }

    /**
     * Determine whether Turnstile is configured.
     */
    public function isConfigured(): bool
    {
        return ! empty($this->siteKey) && ! empty($this->secretKey);
    }

    /**
     * Verify a Turnstile response token with Cloudflare's siteverify API.
     *
     * @param string|null $token The cf-turnstile-response token submitted by the visitor.
     * @param string|null $ip Visitor remote IP address if available.
     * @return bool True if Cloudflare validates the token; false on invalid token, timeout, or failure.
     */
    public function verify(?string $token, ?string $ip = null): bool
    {
        // Missing or non-string tokens fail immediately
        if (empty($token) || ! is_string($token)) {
            return false;
        }

        // Fail-closed if secret key is missing
        if (empty($this->secretKey)) {
            Log::error('Turnstile verification failed: TURNSTILE_SECRET_KEY is not configured in services.');
            return false;
        }

        try {
            $payload = [
                'secret' => $this->secretKey,
                'response' => $token,
            ];

            if (! empty($ip)) {
                $payload['remoteip'] = $ip;
            }

            // Execute POST request with strict timeouts (5s connect, 10s total)
            $response = Http::asForm()
                ->connectTimeout(5)
                ->timeout(10)
                ->post(self::VERIFY_URL, $payload);

            if (! $response->successful()) {
                Log::warning('Turnstile verification failed: upstream Cloudflare endpoint returned non-200 HTTP code', [
                    'status' => $response->status(),
                ]);
                return false;
            }

            $body = $response->json();

            if (! is_array($body) || empty($body['success']) || $body['success'] !== true) {
                // Log upstream error codes safely without exposing secrets or token values
                $errorCodes = is_array($body) ? ($body['error-codes'] ?? ['verification_failed']) : ['invalid_response_format'];
                
                Log::notice('Turnstile verification rejected token', [
                    'error_codes' => $errorCodes,
                    'hostname' => is_array($body) ? ($body['hostname'] ?? null) : null,
                ]);

                return false;
            }

            return true;
        } catch (Throwable $e) {
            // Log connection timeouts, network interruptions, or DNS errors without exposing secret or token
            Log::error('Turnstile verification network or communication exception: ' . $e->getMessage(), [
                'exception' => get_class($e),
            ]);

            // Fail-closed on network errors
            return false;
        }
    }
}

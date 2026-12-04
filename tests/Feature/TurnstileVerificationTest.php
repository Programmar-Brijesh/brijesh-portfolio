<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use App\Services\TurnstileService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class TurnstileVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'services.turnstile.site_key' => '0x4AAAAAAF-test-sitekey',
            'services.turnstile.secret_key' => '0x4AAAAAAF-test-secretkey',
        ]);
    }

    protected function tearDown(): void
    {
        RateLimiter::clear(strtolower('admin@programmerbrijesh.com').'|127.0.0.1');
        parent::tearDown();
    }

    /**
     * 1. TurnstileService returns true when Cloudflare API returns success=true.
     */
    public function test_turnstile_service_returns_true_on_successful_verification(): void
    {
        Http::fake([
            TurnstileService::VERIFY_URL => Http::response([
                'success' => true,
                'challenge_ts' => now()->toIso8601String(),
                'hostname' => 'programmerbrijesh.com',
            ], 200),
        ]);

        $service = new TurnstileService();
        $result = $service->verify('valid-token-12345', '192.168.1.1');

        $this->assertTrue($result);

        Http::assertSent(function ($request) {
            return $request->url() === TurnstileService::VERIFY_URL &&
                   $request['secret'] === '0x4AAAAAAF-test-secretkey' &&
                   $request['response'] === 'valid-token-12345' &&
                   $request['remoteip'] === '192.168.1.1';
        });
    }

    /**
     * 2. TurnstileService returns false when Cloudflare API returns success=false.
     */
    public function test_turnstile_service_returns_false_on_failed_verification(): void
    {
        Http::fake([
            TurnstileService::VERIFY_URL => Http::response([
                'success' => false,
                'error-codes' => ['invalid-input-response'],
            ], 200),
        ]);

        $service = new TurnstileService();
        $result = $service->verify('invalid-token-xyz');

        $this->assertFalse($result);
    }

    /**
     * 3. TurnstileService returns false for empty or missing tokens without calling Cloudflare.
     */
    public function test_turnstile_service_returns_false_for_missing_or_empty_tokens(): void
    {
        Http::fake();

        $service = new TurnstileService();

        $this->assertFalse($service->verify(''));
        $this->assertFalse($service->verify(null));

        Http::assertNothingSent();
    }

    /**
     * 4. TurnstileService returns false on expired or reused tokens (timeout-or-duplicate).
     */
    public function test_turnstile_service_returns_false_on_expired_or_reused_token(): void
    {
        Http::fake([
            TurnstileService::VERIFY_URL => Http::response([
                'success' => false,
                'error-codes' => ['timeout-or-duplicate'],
            ], 200),
        ]);

        $service = new TurnstileService();
        $result = $service->verify('reused-token-abc');

        $this->assertFalse($result);
    }

    /**
     * 5. TurnstileService fails closed on upstream HTTP server errors (non-200).
     */
    public function test_turnstile_service_fails_closed_on_upstream_http_error(): void
    {
        Http::fake([
            TurnstileService::VERIFY_URL => Http::response('Internal Server Error', 500),
        ]);

        $service = new TurnstileService();
        $result = $service->verify('some-token');

        $this->assertFalse($result);
    }

    /**
     * 6. TurnstileService fails closed safely on network or timeout exceptions.
     */
    public function test_turnstile_service_fails_closed_on_network_exception(): void
    {
        Http::fake([
            TurnstileService::VERIFY_URL => function () {
                throw new ConnectionException('Connection to challenges.cloudflare.com timed out.');
            },
        ]);

        $service = new TurnstileService();
        $result = $service->verify('some-token');

        $this->assertFalse($result);
    }

    /**
     * 7. TurnstileService fails closed in production when TURNSTILE_SECRET_KEY is not configured.
     */
    public function test_turnstile_service_fails_closed_when_secret_key_is_missing(): void
    {
        Http::fake();
        config(['services.turnstile.secret_key' => null]);

        $service = new TurnstileService();
        $result = $service->verify('any-token');

        $this->assertFalse($result);
        Http::assertNothingSent();
    }

    /**
     * 8. Admin login rejects requests without Turnstile token.
     */
    public function test_admin_login_rejects_missing_turnstile_token(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@programmerbrijesh.com',
            'password' => bcrypt('AdminSecret@2026'),
        ]);

        $response = $this->post(route('admin.login.store'), [
            'email' => 'admin@programmerbrijesh.com',
            'password' => 'AdminSecret@2026',
        ]);

        $response->assertSessionHasErrors(['cf-turnstile-response']);
        $this->assertGuest();
    }

    /**
     * 9. Admin login rejects requests with invalid Turnstile token.
     */
    public function test_admin_login_rejects_failed_turnstile_verification(): void
    {
        Http::fake([
            TurnstileService::VERIFY_URL => Http::response(['success' => false, 'error-codes' => ['invalid-input-response']], 200),
        ]);

        $admin = User::factory()->admin()->create([
            'email' => 'admin@programmerbrijesh.com',
            'password' => bcrypt('AdminSecret@2026'),
        ]);

        $response = $this->post(route('admin.login.store'), [
            'email' => 'admin@programmerbrijesh.com',
            'password' => 'AdminSecret@2026',
            'cf-turnstile-response' => 'invalid-token',
        ]);

        $response->assertSessionHasErrors(['cf-turnstile-response']);
        $this->assertGuest();
    }

    /**
     * 10. Admin login succeeds when Turnstile verification passes and credentials are valid.
     */
    public function test_admin_login_succeeds_with_valid_turnstile_and_credentials(): void
    {
        Http::fake([
            TurnstileService::VERIFY_URL => Http::response(['success' => true], 200),
        ]);

        $admin = User::factory()->admin()->create([
            'email' => 'admin@programmerbrijesh.com',
            'password' => bcrypt('AdminSecret@2026'),
        ]);

        $response = $this->post(route('admin.login.store'), [
            'email' => 'admin@programmerbrijesh.com',
            'password' => 'AdminSecret@2026',
            'cf-turnstile-response' => 'valid-token',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    /**
     * 11. Public contact form submission rejects requests without Turnstile token.
     */
    public function test_contact_submission_rejects_missing_turnstile_token(): void
    {
        $payload = [
            'name' => 'Alice Developer',
            'email' => 'alice@example.com',
            'subject' => 'Project Architecture Inquiry',
            'message' => 'I would love to discuss building an enterprise web application with Laravel.',
        ];

        $response = $this->from('/#contact')->post(route('contact.store'), $payload);

        $response->assertRedirect('/#contact');
        $response->assertSessionHasErrors(['cf-turnstile-response']);
        $this->assertDatabaseCount('contact_messages', 0);
    }

    /**
     * 12. Public contact form submission rejects failed Turnstile verification and persists no data.
     */
    public function test_contact_submission_rejects_failed_turnstile_verification(): void
    {
        Http::fake([
            TurnstileService::VERIFY_URL => Http::response(['success' => false], 200),
        ]);

        $payload = [
            'name' => 'Alice Developer',
            'email' => 'alice@example.com',
            'subject' => 'Project Architecture Inquiry',
            'message' => 'I would love to discuss building an enterprise web application with Laravel.',
            'cf-turnstile-response' => 'invalid-token-abc',
        ];

        $response = $this->from('/#contact')->post(route('contact.store'), $payload);

        $response->assertRedirect('/#contact');
        $response->assertSessionHasErrors(['cf-turnstile-response']);
        $this->assertDatabaseCount('contact_messages', 0);
    }

    /**
     * 13. Public contact form submission succeeds when Turnstile verification passes.
     */
    public function test_contact_submission_succeeds_with_valid_turnstile(): void
    {
        Mail::fake();
        Http::fake([
            TurnstileService::VERIFY_URL => Http::response(['success' => true], 200),
        ]);

        $payload = [
            'name' => 'Alice Developer',
            'email' => 'alice@example.com',
            'subject' => 'Project Architecture Inquiry',
            'message' => 'I would love to discuss building an enterprise web application with Laravel.',
            'cf-turnstile-response' => 'verified-turnstile-token',
        ];

        $response = $this->from('/#contact')->post(route('contact.store'), $payload);

        $response->assertRedirect('/#contact');
        $response->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Alice Developer',
            'email' => 'alice@example.com',
            'status' => ContactMessage::STATUS_UNREAD,
        ]);
    }

    /**
     * 14. Admin login page renders Turnstile script and widget container.
     */
    public function test_admin_login_screen_renders_turnstile_widget(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertStatus(200);
        $response->assertSee('https://challenges.cloudflare.com/turnstile/v0/api.js');
        $response->assertSee('cf-turnstile');
        $response->assertSee('0x4AAAAAAF-test-sitekey');
        $response->assertSee('data-theme="dark"', false);
    }

    /**
     * 15. Homepage renders Turnstile script and contact widget container.
     */
    public function test_homepage_contact_section_renders_turnstile_widget(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('https://challenges.cloudflare.com/turnstile/v0/api.js');
        $response->assertSee('cf-turnstile');
        $response->assertSee('0x4AAAAAAF-test-sitekey');
        $response->assertSee('data-theme="light"', false);
    }
}

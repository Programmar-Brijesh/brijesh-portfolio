<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\TurnstileService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake([
            TurnstileService::VERIFY_URL => Http::response(['success' => true], 200),
        ]);
    }

    protected function tearDown(): void
    {
        RateLimiter::clear(strtolower('admin@programmerbrijesh.com').'|127.0.0.1');
        parent::tearDown();
    }

    public function test_admin_login_screen_can_be_rendered(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertStatus(200);
        $response->assertSee('Admin Portal');
        $response->assertSee('Administrator Email');
        $response->assertSee('Master Password');
        $response->assertSee('Public registration is permanently disabled');
    }

    public function test_guest_is_redirected_when_accessing_dashboard(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_authenticated_admin_is_redirected_to_dashboard_from_login_screen(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.login'));

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_can_authenticate_with_valid_credentials(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@programmerbrijesh.com',
            'password' => bcrypt('AdminSecret@2026'),
        ]);

        $response = $this->post(route('admin.login.store'), [
            'email' => 'admin@programmerbrijesh.com',
            'password' => 'AdminSecret@2026',
            'cf-turnstile-response' => 'test-valid-turnstile-token',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_cannot_authenticate_with_invalid_password(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@programmerbrijesh.com',
            'password' => bcrypt('CorrectPassword123'),
        ]);

        $response = $this->post(route('admin.login.store'), [
            'email' => 'admin@programmerbrijesh.com',
            'password' => 'WrongPassword123',
            'cf-turnstile-response' => 'test-valid-turnstile-token',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_non_admin_user_cannot_authenticate_into_admin_portal(): void
    {
        $regularUser = User::factory()->create([
            'email' => 'regular@example.com',
            'password' => bcrypt('RegularUserPassword'),
            'is_admin' => false,
        ]);

        $response = $this->post(route('admin.login.store'), [
            'email' => 'regular@example.com',
            'password' => 'RegularUserPassword',
            'cf-turnstile-response' => 'test-valid-turnstile-token',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_non_admin_user_cannot_access_dashboard_even_if_logged_in(): void
    {
        $regularUser = User::factory()->create([
            'is_admin' => false,
        ]);

        $response = $this->actingAs($regularUser)->get(route('admin.dashboard'));

        $this->assertGuest();
        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('email');
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@programmerbrijesh.com',
            'password' => bcrypt('CorrectPassword123'),
        ]);

        // Attempt 5 failed logins
        for ($i = 0; $i < 5; $i++) {
            $response = $this->post(route('admin.login.store'), [
                'email' => 'admin@programmerbrijesh.com',
                'password' => 'WrongPassword',
                'cf-turnstile-response' => 'test-valid-turnstile-token',
            ]);
            $response->assertSessionHasErrors('email');
        }

        // 6th attempt should be blocked by rate limiter
        $blockedResponse = $this->post(route('admin.login.store'), [
            'email' => 'admin@programmerbrijesh.com',
            'password' => 'WrongPassword',
            'cf-turnstile-response' => 'test-valid-turnstile-token',
        ]);

        $blockedResponse->assertSessionHasErrors('email');
        $errorMessage = session('errors')->first('email');
        $this->assertStringContainsString('Too many login attempts', $errorMessage);
    }

    public function test_admin_can_log_out(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.logout'));

        $this->assertGuest();
        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHas('status');
    }

    public function test_public_registration_is_strictly_disabled(): void
    {
        $getResponse = $this->get('/register');
        $getResponse->assertStatus(404);

        $postResponse = $this->post('/register', [
            'name' => 'Unauthorized User',
            'email' => 'unauth@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);
        $postResponse->assertStatus(404);
    }

    public function test_login_validation_requires_email_and_password(): void
    {
        $response = $this->from(route('admin.login'))->post(route('admin.login.store'), [
            'email' => '',
            'password' => '',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors(['email', 'password']);
    }

    public function test_session_is_regenerated_upon_successful_login(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@programmerbrijesh.com',
            'password' => bcrypt('ValidPassword123'),
        ]);

        $this->get(route('admin.login'));
        $originalSessionId = session()->getId();

        $this->post(route('admin.login.store'), [
            'email' => 'admin@programmerbrijesh.com',
            'password' => 'ValidPassword123',
        ]);

        $newSessionId = session()->getId();
        $this->assertNotEquals($originalSessionId, $newSessionId);
    }

    public function test_admin_dashboard_renders_with_real_statistics_and_completion(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Brijesh Admin',
            'email' => 'admin@programmerbrijesh.com',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Welcome back, Brijesh Admin');
        $response->assertSee('Profile Completion');
        $response->assertSee('Total Projects');
        $response->assertSee('Total Skills');
        $response->assertSee('Experience Entries');
        $response->assertSee('Recent Contact Messages');
        $response->assertSee('Sign Out');
    }

    public function test_admin_login_renders_stealth_forgot_password_dollar_control(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertStatus(200);

        // Verify semantic button displaying only $
        $response->assertSee('<button type="button" class="line-num console-prompt-btn" id="forgotPasswordTrigger" aria-label="Forgot Password">$</button>', false);

        // Verify no title attribute on the button
        $this->assertStringNotContainsString('id="forgotPasswordTrigger" title=', $response->getContent());

        // Verify no href or data-url attribute on the button element
        $this->assertStringNotContainsString('id="forgotPasswordTrigger" href=', $response->getContent());
        $this->assertStringNotContainsString('id="forgotPasswordTrigger" data-url=', $response->getContent());
        $this->assertStringNotContainsString('id="forgotPasswordTrigger" data-href=', $response->getContent());

        // Verify JavaScript navigates using window.location.assign
        $response->assertSee('window.location.assign(existingForgotPasswordUrl)', false);
    }
}

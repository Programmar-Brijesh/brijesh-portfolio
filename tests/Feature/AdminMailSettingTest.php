<?php

namespace Tests\Feature;

use App\Mail\AdminContactNotificationMail;
use App\Mail\NewContactMessageMail;
use App\Mail\SmtpTestMail;
use App\Mail\VisitorContactConfirmationMail;
use App\Models\ContactMessage;
use App\Models\MailSetting;
use App\Models\User;
use App\Services\MailConfigurationService;
use App\Services\TurnstileService;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminMailSettingTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();

        Http::fake([
            TurnstileService::VERIFY_URL => Http::response(['success' => true], 200),
        ]);

        $this->admin = User::factory()->create([
            'email' => 'admin@programmerbrijesh.com',
            'is_admin' => true,
        ]);

        $this->regularUser = User::factory()->create([
            'email' => 'user@programmerbrijesh.com',
            'is_admin' => false,
        ]);
    }

    /**
     * 1. Guest is redirected to admin login screen.
     */
    public function test_guest_is_redirected_to_admin_login(): void
    {
        $response = $this->get(route('admin.mail-settings.edit'));
        $response->assertRedirect(route('admin.login'));

        $updateResponse = $this->put(route('admin.mail-settings.update'), []);
        $updateResponse->assertRedirect(route('admin.login'));

        $testResponse = $this->post(route('admin.mail-settings.test'), []);
        $testResponse->assertRedirect(route('admin.login'));
    }

    /**
     * 2. Non-admin authenticated user is denied access.
     */
    public function test_non_admin_cannot_access_or_update_mail_settings(): void
    {
        $this->actingAs($this->regularUser);

        $response = $this->get(route('admin.mail-settings.edit'));
        $this->assertGuest();
        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('email');

        $this->actingAs($this->regularUser);
        $updateResponse = $this->put(route('admin.mail-settings.update'), [
            'mail_mailer' => 'smtp',
            'mail_from_address' => 'hacked@example.com',
            'mail_from_name' => 'Hacker',
        ]);
        $this->assertGuest();
        $updateResponse->assertRedirect(route('admin.login'));

        $this->actingAs($this->regularUser);
        $testResponse = $this->post(route('admin.mail-settings.test'), [
            'test_recipient' => 'test@example.com',
        ]);
        $this->assertGuest();
        $testResponse->assertRedirect(route('admin.login'));
    }

    /**
     * 3. Admin can view mail settings page with initial database singleton.
     */
    public function test_admin_can_view_mail_settings_page(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('admin.mail-settings.edit'));

        $response->assertOk();
        $response->assertViewIs('admin.mail-settings.edit');
        $response->assertViewHas('mailSetting');
        $response->assertSee('Mail &amp; SMTP Configuration', false);
        $response->assertSee('SMTP Host', false);
        $response->assertSee('Live Diagnostic Delivery Test', false);

        // Verify singleton exists in database
        $this->assertDatabaseHas('mail_settings', [
            'is_singleton' => true,
        ]);
    }

    /**
     * 4. SMTP password is never exposed in raw HTML or serialized JSON.
     */
    public function test_smtp_password_is_never_exposed_in_html_or_json(): void
    {
        $setting = MailSetting::getSingleton();
        $secretPassword = 'super-secret-smtp-password-12345';
        $setting->mail_password = $secretPassword;
        $setting->save();

        $this->actingAs($this->admin);

        $response = $this->get(route('admin.mail-settings.edit'));
        $response->assertOk();

        // Must not contain the plaintext password anywhere in the rendered HTML
        $response->assertDontSee($secretPassword);
        // Must not contain the encrypted cipher text in the password input value
        $response->assertDontSee('value="' . $setting->getRawOriginal('mail_password') . '"', false);

        // Serialization check: toArray() and toJson() must hide 'mail_password'
        $array = $setting->fresh()->toArray();
        $this->assertArrayNotHasKey('mail_password', $array);
        $this->assertStringNotContainsString($secretPassword, $setting->fresh()->toJson());
    }

    /**
     * 5. Admin can update mail settings and encrypts new password.
     */
    public function test_admin_can_update_mail_settings(): void
    {
        $this->actingAs($this->admin);

        $payload = [
            'mail_mailer' => 'smtp',
            'mail_host' => 'smtp.mailgun.org',
            'mail_port' => 587,
            'mail_encryption' => 'tls',
            'mail_username' => 'postmaster@mg.programmerbrijesh.com',
            'mail_password' => 'new-secret-app-token',
            'mail_from_address' => 'hello@programmerbrijesh.com',
            'mail_from_name' => 'Brijesh Portfolio',
            'admin_notification_email' => 'admin-inbox@programmerbrijesh.com',
            'admin_notifications_enabled' => '1',
            'visitor_confirmation_enabled' => '1',
        ];

        $response = $this->put(route('admin.mail-settings.update'), $payload);

        $response->assertRedirect(route('admin.mail-settings.edit'));
        $response->assertSessionHas('success');

        $setting = MailSetting::getSingleton()->fresh();
        $this->assertEquals('smtp', $setting->mail_mailer);
        $this->assertEquals('smtp.mailgun.org', $setting->mail_host);
        $this->assertEquals(587, $setting->mail_port);
        $this->assertEquals('tls', $setting->mail_encryption);
        $this->assertEquals('postmaster@mg.programmerbrijesh.com', $setting->mail_username);
        $this->assertEquals('hello@programmerbrijesh.com', $setting->mail_from_address);
        $this->assertEquals('Brijesh Portfolio', $setting->mail_from_name);
        $this->assertEquals('admin-inbox@programmerbrijesh.com', $setting->admin_notification_email);
        $this->assertTrue($setting->admin_notifications_enabled);
        $this->assertTrue($setting->visitor_confirmation_enabled);

        // Verify password is encrypted in database and decodable via service
        $this->assertNotEquals('new-secret-app-token', $setting->getRawOriginal('mail_password'));
        $this->assertEquals('new-secret-app-token', $setting->getDecryptedPassword());
    }

    /**
     * 6. Blank password submission preserves the existing encrypted password.
     */
    public function test_blank_password_preserves_existing_password(): void
    {
        $setting = MailSetting::getSingleton();
        $originalPassword = 'initial-secure-password';
        $setting->mail_password = $originalPassword;
        $setting->save();

        $this->actingAs($this->admin);

        $payload = [
            'mail_mailer' => 'smtp',
            'mail_host' => 'smtp.gmail.com',
            'mail_port' => 587,
            'mail_encryption' => 'tls',
            'mail_username' => 'brijesh@gmail.com',
            'mail_password' => '', // Left empty intentionally
            'mail_from_address' => 'brijesh@programmerbrijesh.com',
            'mail_from_name' => 'Programmer Brijesh',
            'admin_notification_email' => 'admin@programmerbrijesh.com',
            'admin_notifications_enabled' => '1',
            'visitor_confirmation_enabled' => '1',
        ];

        $response = $this->put(route('admin.mail-settings.update'), $payload);
        $response->assertRedirect(route('admin.mail-settings.edit'));

        $fresh = $setting->fresh();
        $this->assertEquals($originalPassword, $fresh->getDecryptedPassword());
        $this->assertTrue($fresh->has_password);
    }

    /**
     * 7. Validation rejects invalid transport, port, or email formats.
     */
    public function test_validation_rejects_invalid_mail_settings(): void
    {
        $this->actingAs($this->admin);

        $invalidPayload = [
            'mail_mailer' => 'unsupported_driver',
            'mail_port' => 999999, // Out of range
            'mail_encryption' => 'invalid_encryption',
            'mail_from_address' => 'not-an-email',
            'mail_from_name' => '',
            'admin_notification_email' => 'invalid-admin-email',
        ];

        $response = $this->put(route('admin.mail-settings.update'), $invalidPayload);

        $response->assertSessionHasErrors([
            'mail_mailer',
            'mail_port',
            'mail_encryption',
            'mail_from_address',
            'mail_from_name',
            'admin_notification_email',
        ]);
    }

    /**
     * 8. Admin can run SMTP diagnostic delivery test.
     */
    public function test_admin_can_run_smtp_diagnostic_delivery_test(): void
    {
        $this->actingAs($this->admin);

        // Configure setting to use array mailer for clean testing
        $setting = MailSetting::getSingleton();
        $setting->update([
            'mail_mailer' => 'array',
            'mail_from_address' => 'system@programmerbrijesh.com',
            'mail_from_name' => 'System Tester',
        ]);

        $payload = [
            'test_recipient' => 'test-recipient@example.com',
            'test_unsaved' => 0,
        ];

        $response = $this->postJson(route('admin.mail-settings.test'), $payload);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
        ]);

        $setting->refresh();
        $this->assertNotNull($setting->last_tested_at);
        $this->assertEquals('success', $setting->last_test_status);
        $this->assertNull($setting->last_test_error);
    }

    /**
     * 9. Admin can test unsaved form configuration without altering database state.
     */
    public function test_admin_can_test_unsaved_configuration(): void
    {
        $this->actingAs($this->admin);

        $setting = MailSetting::getSingleton();
        $setting->update([
            'mail_mailer' => 'smtp',
            'mail_host' => 'saved-host.example.com',
        ]);

        $payload = [
            'test_recipient' => 'live-preview@example.com',
            'test_unsaved' => 1,
            'mail_mailer' => 'array',
            'mail_host' => 'unsaved-temporary-host.example.com',
            'mail_port' => 2525,
            'mail_from_address' => 'temp@example.com',
            'mail_from_name' => 'Temp Tester',
        ];

        $response = $this->postJson(route('admin.mail-settings.test'), $payload);

        $response->assertOk();
        $response->assertJson(['success' => true]);

        // Database settings must not have changed
        $setting->refresh();
        $this->assertEquals('saved-host.example.com', $setting->mail_host);
        $this->assertEquals('smtp', $setting->mail_mailer);
    }

    /**
     * 10. Contact submission sends both Admin Notification and Visitor Confirmation emails.
     */
    public function test_contact_submission_sends_admin_and_visitor_emails(): void
    {
        Mail::fake();

        $setting = MailSetting::getSingleton();
        $setting->update([
            'admin_notification_email' => 'admin-target@programmerbrijesh.com',
            'admin_notifications_enabled' => true,
            'visitor_confirmation_enabled' => true,
        ]);

        $payload = [
            'name' => 'David Client',
            'email' => 'david@clientcorp.com',
            'subject' => 'Project Collaboration',
            'message' => 'We would love to discuss a new software project.',
            'cf-turnstile-response' => 'test-token',
        ];

        $response = $this->from('/#contact')->post(route('contact.store'), $payload);
        $response->assertRedirect('/#contact');

        // 1. Admin Notification sent to configured admin recipient with visitor Reply-To
        Mail::assertSent(AdminContactNotificationMail::class, function (AdminContactNotificationMail $mail) {
            return $mail->hasTo('admin-target@programmerbrijesh.com') &&
                   $mail->hasReplyTo('david@clientcorp.com') &&
                   $mail->contactMessage->subject === 'Project Collaboration';
        });

        // 2. Also satisfies backward-compatible NewContactMessageMail assertion
        Mail::assertSent(NewContactMessageMail::class);

        // 3. Visitor Confirmation sent to the visitor
        Mail::assertSent(VisitorContactConfirmationMail::class, function (VisitorContactConfirmationMail $mail) {
            return $mail->hasTo('david@clientcorp.com') &&
                   $mail->contactMessage->name === 'David Client';
        });
    }

    /**
     * 11. Notification toggles are strictly respected.
     */
    public function test_notification_toggles_disable_emails(): void
    {
        Mail::fake();

        $setting = MailSetting::getSingleton();
        $setting->update([
            'admin_notification_email' => 'admin@programmerbrijesh.com',
            'admin_notifications_enabled' => false,
            'visitor_confirmation_enabled' => false,
        ]);

        $payload = [
            'name' => 'Silent Sender',
            'email' => 'silent@example.com',
            'subject' => 'No Emails Sent',
            'message' => 'Both email notifications are toggled off in settings.',
            'cf-turnstile-response' => 'test-token',
        ];

        $response = $this->post(route('contact.store'), $payload);
        $response->assertSessionHasNoErrors();

        // Neither admin nor visitor emails should be dispatched
        Mail::assertNothingSent();

        // But contact message must still be safely persisted
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'silent@example.com',
            'subject' => 'No Emails Sent',
        ]);
    }

    /**
     * 12. Contact message is never rolled back or lost even if mail transport throws an exception.
     */
    public function test_contact_message_persists_when_mail_transport_throws_exception(): void
    {
        Mail::shouldReceive('to->send')
            ->andThrow(new Exception('Connection to SMTP server failed completely.'));

        $payload = [
            'name' => 'Survivor Sender',
            'email' => 'survivor@example.com',
            'subject' => 'Critical Persistence Inquiry',
            'message' => 'This message must be saved regardless of whether the mail server is down.',
            'cf-turnstile-response' => 'test-token',
        ];

        $response = $this->from('/#contact')->post(route('contact.store'), $payload);

        $response->assertRedirect('/#contact');
        $response->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Survivor Sender',
            'email' => 'survivor@example.com',
            'subject' => 'Critical Persistence Inquiry',
            'status' => ContactMessage::STATUS_UNREAD,
        ]);
    }
}

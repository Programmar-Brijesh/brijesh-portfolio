<?php

namespace Tests\Feature;

use App\Mail\NewContactMessageMail;
use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\User;
use App\Services\ContactService;
use App\Services\TurnstileService;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake([
            TurnstileService::VERIFY_URL => Http::response(['success' => true], 200),
        ]);
    }

    /**
     * 1. Valid public submission stores message and redirects to contact section with success.
     */
    public function test_valid_public_submission_succeeds_and_redirects(): void
    {
        Mail::fake();

        $payload = [
            'name' => 'Alice Developer',
            'email' => 'alice@example.com',
            'subject' => 'Project Architecture Inquiry',
            'message' => 'I would love to discuss building an enterprise web application with Laravel.',
            'cf-turnstile-response' => 'test-valid-turnstile-token',
        ];

        $response = $this->from('/#contact')->post(route('contact.store'), $payload);

        $response->assertRedirect('/#contact');
        $response->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Alice Developer',
            'email' => 'alice@example.com',
            'subject' => 'Project Architecture Inquiry',
            'status' => ContactMessage::STATUS_UNREAD,
        ]);
    }

    /**
     * 2. Invalid form validation rejects missing or invalid inputs with session errors.
     */
    public function test_form_validation_rejects_missing_and_invalid_inputs(): void
    {
        // Empty payload
        $response = $this->from('/#contact')->post(route('contact.store'), []);

        $response->assertSessionHasErrors(['name', 'email', 'subject', 'message', 'cf-turnstile-response']);

        // Invalid email format and oversized strings
        $invalidPayload = [
            'name' => str_repeat('A', 101),
            'email' => 'not-an-email',
            'subject' => str_repeat('B', 201),
            'message' => str_repeat('C', 5001),
            'cf-turnstile-response' => 'test-valid-turnstile-token',
        ];

        $responseInvalid = $this->from('/#contact')->post(route('contact.store'), $invalidPayload);

        $responseInvalid->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
        $this->assertDatabaseCount('contact_messages', 0);
    }

    /**
     * 3. Database persistence stores privacy-conscious ip_hash and unread status.
     */
    public function test_database_persistence_records_ip_hash_without_raw_ip(): void
    {
        Mail::fake();

        $rawIp = '203.0.113.195';

        $this->withServerVariables(['REMOTE_ADDR' => $rawIp])
            ->post(route('contact.store'), [
                'name' => 'Bob Tester',
                'email' => 'bob@example.com',
                'subject' => 'Security Audit',
                'message' => 'Hello Brijesh, checking security architecture.',
                'cf-turnstile-response' => 'test-valid-turnstile-token',
            ]);

        $message = ContactMessage::first();

        $this->assertNotNull($message);
        $this->assertSame(ContactMessage::STATUS_UNREAD, $message->status);
        $this->assertNotNull($message->ip_hash);
        $this->assertNotSame($rawIp, $message->ip_hash);
        $this->assertSame(hash('sha256', $rawIp . config('app.key')), $message->ip_hash);
    }

    /**
     * 4. Honeypot spam rejection blocks submissions with filled trap fields.
     */
    public function test_honeypot_field_rejects_spambot_submissions(): void
    {
        Mail::fake();

        $payload = [
            'name' => 'Spam Bot',
            'email' => 'bot@spammer.com',
            'subject' => 'Buy Cheap Meds',
            'message' => 'Click this spam link immediately.',
            '_hp_website' => 'http://spamlink.com', // Honeypot filled
            'cf-turnstile-response' => 'test-valid-turnstile-token',
        ];

        $response = $this->from('/#contact')->post(route('contact.store'), $payload);

        $response->assertSessionHasErrors(['_hp_website']);
        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    /**
     * 5. Rate limiting prevents excessive submissions from a single client.
     */
    public function test_rate_limiting_enforces_maximum_attempts(): void
    {
        Mail::fake();

        $payload = [
            'name' => 'Rapid Sender',
            'email' => 'rapid@example.com',
            'subject' => 'Testing Speed Limits',
            'message' => 'Message load test.',
            'cf-turnstile-response' => 'test-valid-turnstile-token',
        ];

        // 5 allowed requests
        for ($i = 1; $i <= 5; $i++) {
            $res = $this->post(route('contact.store'), $payload);
            $res->assertSessionHasNoErrors();
        }

        // 6th request within same minute should hit 429 Too Many Requests
        $overflowResponse = $this->post(route('contact.store'), $payload);
        $overflowResponse->assertStatus(429);
    }

    /**
     * 6. Email notification is dispatched to administrator upon message creation.
     */
    public function test_email_notification_is_sent_to_administrator(): void
    {
        Mail::fake();

        Profile::create([
            'is_singleton' => true,
            'full_name' => 'Brijesh Verma',
            'email' => 'admin@programmerbrijesh.com',
        ]);

        $this->post(route('contact.store'), [
            'name' => 'Hiring Manager',
            'email' => 'recruiter@techcorp.com',
            'subject' => 'Senior Full Stack Role',
            'message' => 'We have a great full stack opportunity for you.',
            'cf-turnstile-response' => 'test-valid-turnstile-token',
        ]);

        Mail::assertSent(NewContactMessageMail::class, function (NewContactMessageMail $mail) {
            return $mail->hasTo('admin@programmerbrijesh.com') &&
                   $mail->contactMessage->email === 'recruiter@techcorp.com' &&
                   $mail->contactMessage->subject === 'Senior Full Stack Role';
        });
    }

    /**
     * 7. Mail failure does not delete or roll back successfully saved contact message.
     */
    public function test_mail_failure_does_not_lose_saved_message(): void
    {
        Mail::shouldReceive('to->send')
            ->andThrow(new Exception('SMTP connection timed out'));

        $this->post(route('contact.store'), [
            'name' => 'Resilient Client',
            'email' => 'client@resilience.com',
            'subject' => 'High Priority Project',
            'message' => 'This message must be saved regardless of mail server status.',
            'cf-turnstile-response' => 'test-valid-turnstile-token',
        ]);

        // Message must still exist in the database with status 'unread'
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Resilient Client',
            'email' => 'client@resilience.com',
            'subject' => 'High Priority Project',
            'status' => ContactMessage::STATUS_UNREAD,
        ]);
    }

    /**
     * 8. Guest and non-admin cannot access admin inbox or message details.
     */
    public function test_unauthorized_users_cannot_access_admin_messages(): void
    {
        $message = ContactMessage::factory()->create();

        // 1. Guest access
        $this->get(route('admin.messages.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.messages.show', $message->id))->assertRedirect(route('admin.login'));
        $this->patch(route('admin.messages.read', $message->id))->assertRedirect(route('admin.login'));
        $this->delete(route('admin.messages.destroy', $message->id))->assertRedirect(route('admin.login'));

        // 2. Non-admin user access
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get(route('admin.messages.index'))->assertRedirect(route('admin.login'));
        $this->actingAs($user)->get(route('admin.messages.show', $message->id))->assertRedirect(route('admin.login'));
    }

    /**
     * 9. Admin inbox displays messages, supports pagination, filtering and search.
     */
    public function test_admin_inbox_supports_filtering_and_searching(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        ContactMessage::factory()->create([
            'name' => 'Alice Searchable',
            'email' => 'alice@specialdomain.com',
            'subject' => 'Unique Topic Gamma',
            'status' => ContactMessage::STATUS_UNREAD,
        ]);

        ContactMessage::factory()->create([
            'name' => 'Bob Archive',
            'email' => 'bob@olddomain.com',
            'subject' => 'Standard Inquiry',
            'status' => ContactMessage::STATUS_READ,
        ]);

        // Access all messages
        $allRes = $this->actingAs($admin)->get(route('admin.messages.index'));
        $allRes->assertOk();
        $allRes->assertSee('Alice Searchable');
        $allRes->assertSee('Bob Archive');

        // Filter unread only
        $unreadRes = $this->actingAs($admin)->get(route('admin.messages.index', ['status' => 'unread']));
        $unreadRes->assertOk();
        $unreadRes->assertSee('Alice Searchable');
        $unreadRes->assertDontSee('Bob Archive');

        // Filter read only
        $readRes = $this->actingAs($admin)->get(route('admin.messages.index', ['status' => 'read']));
        $readRes->assertOk();
        $readRes->assertSee('Bob Archive');
        $readRes->assertDontSee('Alice Searchable');

        // Search by subject
        $searchRes = $this->actingAs($admin)->get(route('admin.messages.index', ['q' => 'Unique Topic Gamma']));
        $searchRes->assertOk();
        $searchRes->assertSee('Alice Searchable');
        $searchRes->assertDontSee('Bob Archive');
    }

    /**
     * 10. Message detail page displays details and marks unread message as read automatically.
     */
    public function test_viewing_message_details_displays_content_and_marks_as_read(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $message = ContactMessage::factory()->unread()->create([
            'name' => 'Charlie Details',
            'email' => 'charlie@sample.com',
            'subject' => 'Detailed Project Scope',
            'message' => 'Full text of the engineering inquiry.',
        ]);

        $this->assertTrue($message->isUnread());

        $response = $this->actingAs($admin)->get(route('admin.messages.show', $message->id));

        $response->assertOk();
        $response->assertSee('Charlie Details');
        $response->assertSee('charlie@sample.com');
        $response->assertSee('Detailed Project Scope');
        $response->assertSee('Full text of the engineering inquiry.');
        $response->assertSee('mailto:charlie@sample.com', false);

        // Model in DB should now be marked read
        $message->refresh();
        $this->assertTrue($message->isRead());
    }

    /**
     * 11. Read status can be toggled manually back and forth.
     */
    public function test_admin_can_toggle_message_read_and_unread_status(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $message = ContactMessage::factory()->read()->create();

        // Toggle from read -> unread
        $this->actingAs($admin)->patch(route('admin.messages.read', $message->id));
        $message->refresh();
        $this->assertTrue($message->isUnread());

        // Toggle from unread -> read
        $this->actingAs($admin)->patch(route('admin.messages.read', $message->id));
        $message->refresh();
        $this->assertTrue($message->isRead());
    }

    /**
     * 12. Message deletion removes record from database.
     */
    public function test_admin_can_delete_message(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $message = ContactMessage::factory()->create([
            'name' => 'To Be Deleted',
            'email' => 'delete@example.com',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.messages.destroy', $message->id));

        $response->assertRedirect(route('admin.messages.index'));
        $this->assertDatabaseMissing('contact_messages', [
            'id' => $message->id,
        ]);
    }

    /**
     * 13. XSS payloads are safely escaped in both inbox and message detail view.
     */
    public function test_xss_payloads_are_safely_escaped(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $xssName = '<script>alert("xss-name")</script>';
        $xssSubject = '<img src=x onerror=alert("xss-subject")>';
        $xssMessage = 'Hello <script>document.cookie="stolen"</script> test!';

        $message = ContactMessage::factory()->create([
            'name' => $xssName,
            'subject' => $xssSubject,
            'message' => $xssMessage,
        ]);

        // 1. Inbox listing
        $inboxRes = $this->actingAs($admin)->get(route('admin.messages.index'));
        $inboxRes->assertOk();
        $inboxRes->assertDontSee($xssName, false);
        $inboxRes->assertSee(e($xssName), false);

        // 2. Detail view
        $detailRes = $this->actingAs($admin)->get(route('admin.messages.show', $message->id));
        $detailRes->assertOk();
        $detailRes->assertDontSee($xssMessage, false);
        $detailRes->assertSee(e($xssName), false);
        $detailRes->assertSee(e($xssSubject), false);
    }

    /**
     * 14. Empty inbox displays clean empty state message.
     */
    public function test_empty_inbox_displays_friendly_empty_state(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.messages.index'));

        $response->assertOk();
        $response->assertSee('Your Inbox is Clean');
        $response->assertSee('No visitor contact inquiries have been submitted yet.');
    }
}


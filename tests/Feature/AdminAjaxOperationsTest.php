<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAjaxOperationsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'is_admin' => true,
        ]);
    }

    public function test_projects_index_returns_ajax_json_table(): void
    {
        Project::factory()->count(3)->create(['category' => 'Web Development']);

        $response = $this->actingAs($this->admin)
            ->getJson(route('admin.projects.index'));

        $response->assertOk()
            ->assertJsonStructure([
                'success',
                'html',
                'total',
            ])
            ->assertJson([
                'success' => true,
                'total' => 3,
            ]);
    }

    public function test_project_store_and_update_return_ajax_json(): void
    {
        Storage::fake('public');

        // Store
        $storeResponse = $this->actingAs($this->admin)
            ->postJson(route('admin.projects.store'), [
                'title' => 'Ajax Portfolio Web App',
                'slug' => 'ajax-portfolio-web-app',
                'category' => 'Web Development',
                'short_description' => 'A test summary for AJAX creation.',
                'full_description' => 'Detailed description of the project.',
                'status' => 'completed',
                'technologies' => ['PHP', 'Laravel', 'Vanilla JS'],
                'display_order' => 1,
                'is_published' => true,
                'is_featured' => true,
            ]);

        $storeResponse->assertOk()
            ->assertJson([
                'success' => true,
                'message' => "Project 'Ajax Portfolio Web App' created successfully.",
            ])
            ->assertJsonStructure([
                'project' => ['id', 'title', 'slug'],
                'redirect',
            ]);

        $project = Project::where('slug', 'ajax-portfolio-web-app')->firstOrFail();

        // Update
        $updateResponse = $this->actingAs($this->admin)
            ->putJson(route('admin.projects.update', $project), [
                'title' => 'Updated Ajax Portfolio Web App',
                'slug' => 'ajax-portfolio-web-app',
                'category' => 'Full-Stack',
                'short_description' => 'Updated summary.',
                'full_description' => 'Updated description.',
                'status' => 'completed',
                'technologies' => ['Laravel', 'Vue.js'],
                'display_order' => 2,
                'is_published' => false,
                'is_featured' => false,
            ]);

        $updateResponse->assertOk()
            ->assertJson([
                'success' => true,
                'message' => "Project 'Updated Ajax Portfolio Web App' updated successfully.",
            ]);

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => 'Updated Ajax Portfolio Web App',
            'category' => 'Full-Stack',
        ]);
    }

    public function test_project_store_validation_returns_422_json(): void
    {
        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.projects.store'), []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'category', 'short_description', 'full_description', 'status']);
    }

    public function test_project_toggle_published_and_featured_via_ajax(): void
    {
        $project = Project::factory()->create([
            'is_published' => false,
            'is_featured' => false,
        ]);

        // Toggle published
        $pubResponse = $this->actingAs($this->admin)
            ->patchJson(route('admin.projects.toggle-published', $project));

        $pubResponse->assertOk()
            ->assertJson([
                'success' => true,
                'is_published' => true,
            ]);
        $this->assertTrue($project->fresh()->is_published);

        // Toggle featured
        $featResponse = $this->actingAs($this->admin)
            ->patchJson(route('admin.projects.toggle-featured', $project));

        $featResponse->assertOk()
            ->assertJson([
                'success' => true,
                'is_featured' => true,
            ]);
        $this->assertTrue($project->fresh()->is_featured);
    }

    public function test_project_single_and_bulk_destroy_via_ajax(): void
    {
        $projects = Project::factory()->count(4)->create();

        // Single delete
        $delResponse = $this->actingAs($this->admin)
            ->deleteJson(route('admin.projects.destroy', $projects[0]));

        $delResponse->assertOk()
            ->assertJson([
                'success' => true,
                'message' => "Project '{$projects[0]->title}' deleted successfully.",
            ]);
        $this->assertDatabaseMissing('projects', ['id' => $projects[0]->id]);

        // Bulk delete
        $bulkResponse = $this->actingAs($this->admin)
            ->postJson(route('admin.projects.bulk-destroy'), [
                'ids' => [$projects[1]->id, $projects[2]->id],
            ]);

        $bulkResponse->assertOk()
            ->assertJson([
                'success' => true,
                'count' => 2,
            ]);
        $this->assertDatabaseMissing('projects', ['id' => $projects[1]->id]);
        $this->assertDatabaseMissing('projects', ['id' => $projects[2]->id]);
        $this->assertDatabaseHas('projects', ['id' => $projects[3]->id]);
    }

    public function test_skills_ajax_operations(): void
    {
        $skills = Skill::factory()->count(3)->create(['is_published' => false]);

        // Toggle published
        $response = $this->actingAs($this->admin)
            ->patchJson(route('admin.skills.toggle-published', $skills[0]));

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'is_published' => true,
            ]);

        // Bulk delete
        $bulkResponse = $this->actingAs($this->admin)
            ->postJson(route('admin.skills.bulk-destroy'), [
                'ids' => [$skills[0]->id, $skills[1]->id],
            ]);

        $bulkResponse->assertOk()
            ->assertJson(['success' => true, 'count' => 2]);
    }

    public function test_experience_and_education_ajax_operations(): void
    {
        $exp = Experience::factory()->create(['is_published' => true]);
        $edu = Education::factory()->create(['is_published' => true]);

        // Experience toggle
        $this->actingAs($this->admin)
            ->patchJson(route('admin.experiences.toggle-published', $exp))
            ->assertOk()
            ->assertJson(['success' => true, 'is_published' => false]);

        // Education toggle
        $this->actingAs($this->admin)
            ->patchJson(route('admin.educations.toggle-published', $edu))
            ->assertOk()
            ->assertJson(['success' => true, 'is_published' => false]);

        // Single delete
        $this->actingAs($this->admin)
            ->deleteJson(route('admin.experiences.destroy', $exp))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->actingAs($this->admin)
            ->deleteJson(route('admin.educations.destroy', $edu))
            ->assertOk()
            ->assertJson(['success' => true]);
    }

    public function test_contact_messages_ajax_operations(): void
    {
        $msg = ContactMessage::create([
            'name' => 'Jane Visitor',
            'email' => 'jane@example.com',
            'subject' => 'Project Inquiry',
            'message' => 'Hello, I would love to collaborate on a new project.',
            'is_read' => false,
            'ip_address' => '127.0.0.1',
        ]);

        // Index AJAX
        $indexResponse = $this->actingAs($this->admin)
            ->getJson(route('admin.messages.index'));

        $indexResponse->assertOk()
            ->assertJsonStructure(['success', 'html', 'total', 'unread_count']);

        // Toggle Read
        $toggleResponse = $this->actingAs($this->admin)
            ->patchJson(route('admin.messages.read', $msg->id));

        $toggleResponse->assertOk()
            ->assertJson([
                'success' => true,
                'is_read' => true,
            ]);
        $this->assertTrue($msg->fresh()->is_read);

        // Delete message
        $deleteResponse = $this->actingAs($this->admin)
            ->deleteJson(route('admin.messages.destroy', $msg->id));

        $deleteResponse->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Message from Jane Visitor deleted successfully.',
            ]);
        $this->assertDatabaseMissing('contact_messages', ['id' => $msg->id]);
    }

    public function test_dashboard_stats_ajax_refresh(): void
    {
        $response = $this->actingAs($this->admin)
            ->getJson(route('admin.dashboard'));

        $response->assertOk()
            ->assertJsonStructure([
                'success',
                'stats' => [
                    'project_count',
                    'skills_count',
                    'experience_count',
                    'unread_messages_count',
                    'total_messages_count',
                    'profile_completion_percentage',
                ],
            ])
            ->assertJson(['success' => true]);
    }

    public function test_website_settings_update_via_ajax(): void
    {
        $response = $this->actingAs($this->admin)
            ->putJson(route('admin.website-settings.update'), [
                'website_name' => 'Programmer Brijesh Official',
                'navbar_brand_text' => 'BRIJESH VERMA',
                'footer_heading' => 'Let us Connect',
                'footer_bio' => 'Full-Stack Software Engineer & Solutions Architect',
                'copyright_text' => 'All rights reserved.',
            ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Website configuration updated successfully.',
            ]);
    }

    public function test_profile_update_via_ajax(): void
    {
        $response = $this->actingAs($this->admin)
            ->putJson(route('admin.profile.update'), [
                'full_name' => 'Brijesh Verma',
                'professional_title' => 'Senior Full-Stack Engineer',
                'availability_status' => 'Available for hire',
                'hero_heading' => 'Building Scalable Web Systems',
                'hero_intro' => 'Passionate software engineer building web systems.',
                'about_heading' => 'About Me',
                'about_description' => 'Detailed about description.',
                'email' => 'brijesh@example.com',
                'phone' => '+91 9876543210',
                'location' => 'Mumbai, India',
            ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Profile information updated successfully.',
            ]);
    }
}

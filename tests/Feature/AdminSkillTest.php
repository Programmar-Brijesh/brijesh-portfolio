<?php

namespace Tests\Feature;

use App\Models\Skill;
use App\Models\User;
use App\Services\SkillService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSkillTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_skills_management(): void
    {
        $skill = Skill::factory()->create();

        $this->get(route('admin.skills.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.skills.create'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.skills.store'), [])->assertRedirect(route('admin.login'));
        $this->get(route('admin.skills.edit', $skill))->assertRedirect(route('admin.login'));
        $this->get(route('admin.skills.show', $skill))->assertRedirect(route('admin.login'));
        $this->put(route('admin.skills.update', $skill), [])->assertRedirect(route('admin.login'));
        $this->delete(route('admin.skills.destroy', $skill))->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_access_skills_management(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $skill = Skill::factory()->create();

        $this->actingAs($user)->get(route('admin.skills.index'))->assertRedirect(route('admin.login'));
        $this->actingAs($user)->get(route('admin.skills.create'))->assertRedirect(route('admin.login'));
        $this->actingAs($user)->post(route('admin.skills.store'), [])->assertRedirect(route('admin.login'));
        $this->actingAs($user)->get(route('admin.skills.edit', $skill))->assertRedirect(route('admin.login'));
        $this->actingAs($user)->put(route('admin.skills.update', $skill), [])->assertRedirect(route('admin.login'));
        $this->actingAs($user)->delete(route('admin.skills.destroy', $skill))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_skills_listing_with_empty_state(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.skills.index'));

        $response->assertStatus(200);
        $response->assertSee('Skills & Technologies');
        $response->assertSee('No Skills Found');
    }

    public function test_admin_can_view_skills_listing_with_records(): void
    {
        $admin = User::factory()->admin()->create();

        $skill = Skill::factory()->create([
            'name' => 'Laravel Framework',
            'category' => 'Backend Development',
            'proficiency_level' => 'Expert',
            'proficiency_percentage' => 95,
            'is_published' => true,
            'is_featured' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.skills.index'));

        $response->assertStatus(200);
        $response->assertSee('Laravel Framework');
        $response->assertSee('Backend Development');
        $response->assertSee('Expert');
        $response->assertSee('95%');
        $response->assertSee('Published');
        $response->assertSee('Featured');
    }

    public function test_admin_can_create_a_skill(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'name' => 'Docker & Containerization',
            'category' => 'DevOps & Cloud',
            'proficiency_level' => 'Advanced',
            'proficiency_percentage' => 85,
            'icon_name' => 'bi-boxes',
            'short_description' => 'Multi-container Docker orchestration for local and production workloads.',
            'years_of_experience' => 3.5,
            'is_featured' => true,
            'is_published' => true,
            'display_order' => 2,
        ];

        $response = $this->actingAs($admin)->post(route('admin.skills.store'), $payload);

        $response->assertRedirect(route('admin.skills.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('skills', [
            'name' => 'Docker & Containerization',
            'category' => 'DevOps & Cloud',
            'proficiency_level' => 'Advanced',
            'proficiency_percentage' => 85,
            'icon_name' => 'bi-boxes',
            'is_featured' => 1,
            'is_published' => 1,
            'display_order' => 2,
        ]);
    }

    public function test_admin_can_update_a_skill(): void
    {
        $admin = User::factory()->admin()->create();

        $skill = Skill::factory()->create([
            'name' => 'Old Name',
            'category' => 'Frontend Development',
            'proficiency_level' => 'Intermediate',
            'proficiency_percentage' => 60,
        ]);

        $payload = [
            'name' => 'Vue.js 3 & Pinia',
            'category' => 'Frontend Development',
            'proficiency_level' => 'Advanced',
            'proficiency_percentage' => 88,
            'icon_name' => 'bi-code-slash',
            'short_description' => 'Reactive single page component architecture.',
            'years_of_experience' => 4,
            'is_featured' => true,
            'is_published' => true,
            'display_order' => 1,
        ];

        $response = $this->actingAs($admin)->put(route('admin.skills.update', $skill), $payload);

        $response->assertRedirect(route('admin.skills.index'));
        $response->assertSessionHas('status');

        $skill->refresh();
        $this->assertEquals('Vue.js 3 & Pinia', $skill->name);
        $this->assertEquals('Advanced', $skill->proficiency_level);
        $this->assertEquals(88, $skill->proficiency_percentage);
        $this->assertTrue($skill->is_featured);
        $this->assertEquals(1, $skill->display_order);
    }

    public function test_admin_can_delete_a_skill(): void
    {
        $admin = User::factory()->admin()->create();

        $skill = Skill::factory()->create(['name' => 'Skill To Delete']);

        $response = $this->actingAs($admin)->delete(route('admin.skills.destroy', $skill));

        $response->assertRedirect(route('admin.skills.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseMissing('skills', ['id' => $skill->id]);
    }

    public function test_validation_rejects_invalid_percentages(): void
    {
        $admin = User::factory()->admin()->create();

        // 1. Percentage > 100
        $responseHigh = $this->actingAs($admin)->post(route('admin.skills.store'), [
            'name' => 'Invalid High',
            'category' => 'Database',
            'proficiency_level' => 'Expert',
            'proficiency_percentage' => 105,
        ]);
        $responseHigh->assertSessionHasErrors(['proficiency_percentage']);

        // 2. Percentage < 0
        $responseLow = $this->actingAs($admin)->post(route('admin.skills.store'), [
            'name' => 'Invalid Low',
            'category' => 'Database',
            'proficiency_level' => 'Expert',
            'proficiency_percentage' => -10,
        ]);
        $responseLow->assertSessionHasErrors(['proficiency_percentage']);

        // 3. Non-integer percentage
        $responseString = $this->actingAs($admin)->post(route('admin.skills.store'), [
            'name' => 'Invalid Type',
            'category' => 'Database',
            'proficiency_level' => 'Expert',
            'proficiency_percentage' => 'ninety',
        ]);
        $responseString->assertSessionHasErrors(['proficiency_percentage']);
    }

    public function test_custom_categories_are_supported(): void
    {
        $admin = User::factory()->admin()->create();

        $customCategory = 'Artificial Intelligence & Machine Learning';

        $payload = [
            'name' => 'PyTorch & Neural Networks',
            'category' => $customCategory,
            'proficiency_level' => 'Intermediate',
            'proficiency_percentage' => 70,
        ];

        $response = $this->actingAs($admin)->post(route('admin.skills.store'), $payload);

        $response->assertRedirect(route('admin.skills.index'));

        $this->assertDatabaseHas('skills', [
            'name' => 'PyTorch & Neural Networks',
            'category' => $customCategory,
        ]);

        $skill = Skill::where('name', 'PyTorch & Neural Networks')->first();
        $this->assertEquals($customCategory, $skill->category);
    }

    public function test_draft_skills_are_excluded_from_public_queries(): void
    {
        $service = app(SkillService::class);

        $published = Skill::factory()->create([
            'name' => 'Published Skill',
            'is_published' => true,
        ]);

        $draft = Skill::factory()->draft()->create([
            'name' => 'Secret Draft Skill',
            'is_featured' => true,
        ]);

        $publicSkills = $service->getPublishedSkills();
        $this->assertTrue($publicSkills->contains($published));
        $this->assertFalse($publicSkills->contains($draft));

        $featuredSkills = $service->getFeaturedSkills();
        $this->assertFalse($featuredSkills->contains($draft));
    }

    public function test_published_skills_are_returned_correctly(): void
    {
        $service = app(SkillService::class);

        $backendSkill = Skill::factory()->create([
            'name' => 'PHP',
            'category' => 'Backend Development',
            'is_published' => true,
        ]);

        $frontendSkill = Skill::factory()->create([
            'name' => 'CSS',
            'category' => 'Frontend Development',
            'is_published' => true,
        ]);

        // Query all published
        $all = $service->getPublishedSkills();
        $this->assertCount(2, $all);

        // Query by category
        $backendOnly = $service->getPublishedSkills('Backend Development');
        $this->assertTrue($backendOnly->contains($backendSkill));
        $this->assertFalse($backendOnly->contains($frontendSkill));

        // Grouped by category
        $grouped = $service->getGroupedPublishedSkills();
        $this->assertTrue($grouped->has('Backend Development'));
        $this->assertTrue($grouped->has('Frontend Development'));
    }

    public function test_featured_skills_are_retrieved_correctly(): void
    {
        $service = app(SkillService::class);

        $featured = Skill::factory()->featured()->create([
            'name' => 'Laravel Core',
            'is_published' => true,
        ]);

        $notFeatured = Skill::factory()->create([
            'name' => 'Normal Skill',
            'is_featured' => false,
            'is_published' => true,
        ]);

        $results = $service->getFeaturedSkills();
        $this->assertTrue($results->contains($featured));
        $this->assertFalse($results->contains($notFeatured));
    }

    public function test_display_ordering_works_correctly(): void
    {
        $service = app(SkillService::class);

        $skillC = Skill::factory()->create(['name' => 'Skill C', 'display_order' => 30]);
        $skillA = Skill::factory()->create(['name' => 'Skill A', 'display_order' => 10]);
        $skillB = Skill::factory()->create(['name' => 'Skill B', 'display_order' => 20]);

        $ordered = $service->getPublishedSkills();
        $this->assertEquals('Skill A', $ordered[0]->name);
        $this->assertEquals('Skill B', $ordered[1]->name);
        $this->assertEquals('Skill C', $ordered[2]->name);
    }

    public function test_admin_can_filter_skills_by_search_category_and_proficiency(): void
    {
        $admin = User::factory()->admin()->create();

        Skill::factory()->create([
            'name' => 'Node.js Runtime',
            'category' => 'Backend Development',
            'proficiency_level' => 'Advanced',
        ]);

        Skill::factory()->create([
            'name' => 'React Library',
            'category' => 'Frontend Development',
            'proficiency_level' => 'Intermediate',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.skills.index', [
            'search' => 'Node',
            'category' => 'Backend Development',
            'proficiency_level' => 'Advanced',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Node.js Runtime');
        $response->assertDontSee('React Library');
    }

    public function test_dashboard_displays_accurate_skills_count(): void
    {
        $admin = User::factory()->admin()->create();

        Skill::factory()->count(4)->create();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Total Skills');
        $response->assertSee('4');
    }
}

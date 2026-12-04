<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use App\Services\ProjectService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminProjectTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        // Clean up test images in public/uploads/projects/
        $uploadDir = public_path('uploads/projects');
        if (File::isDirectory($uploadDir)) {
            $files = File::files($uploadDir);
            foreach ($files as $file) {
                if (str_starts_with($file->getFilename(), 'project_') && (str_ends_with($file->getFilename(), '.jpg') || str_ends_with($file->getFilename(), '.png') || str_ends_with($file->getFilename(), '.webp'))) {
                    File::delete($file->getRealPath());
                }
            }
        }

        parent::tearDown();
    }

    public function test_guest_cannot_access_projects_index(): void
    {
        $response = $this->get(route('admin.projects.index'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_guest_cannot_access_project_create(): void
    {
        $response = $this->get(route('admin.projects.create'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_access_projects(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->get(route('admin.projects.index'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_projects_index_with_empty_state(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.projects.index'));

        $response->assertStatus(200);
        $response->assertSee('Projects Management');
        $response->assertSee('No Projects Found');
    }

    public function test_admin_can_view_projects_index_with_records(): void
    {
        $admin = User::factory()->admin()->create();

        $project = Project::factory()->create([
            'title' => 'E-Commerce Platform',
            'category' => 'Web App',
            'status' => 'completed',
            'is_published' => true,
            'is_featured' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.projects.index'));

        $response->assertStatus(200);
        $response->assertSee('E-Commerce Platform');
        $response->assertSee('Web App');
        $response->assertSee('Completed');
        $response->assertSee('Published');
        $response->assertSee('Featured');
    }

    public function test_admin_can_filter_projects_by_search_and_category(): void
    {
        $admin = User::factory()->admin()->create();

        Project::factory()->create(['title' => 'Alpha API Service', 'category' => 'Backend']);
        Project::factory()->create(['title' => 'Beta Mobile Application', 'category' => 'Mobile']);

        $response = $this->actingAs($admin)->get(route('admin.projects.index', [
            'search' => 'Alpha',
            'category' => 'Backend',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Alpha API Service');
        $response->assertDontSee('Beta Mobile Application');
    }

    public function test_admin_can_filter_projects_by_publication_status(): void
    {
        $admin = User::factory()->admin()->create();

        Project::factory()->create(['title' => 'Live Portfolio Project', 'is_published' => true]);
        Project::factory()->draft()->create(['title' => 'Secret Draft Project']);

        $response = $this->actingAs($admin)->get(route('admin.projects.index', [
            'is_published' => '0',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Secret Draft Project');
        $response->assertDontSee('Live Portfolio Project');
    }

    public function test_admin_can_view_project_create_page(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.projects.create'));

        $response->assertStatus(200);
        $response->assertSee('Create New Project');
        $response->assertSee('1. Basic Information');
        $response->assertSee('3. Technology Stack');
    }

    public function test_admin_can_store_new_project_with_valid_data(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'title' => 'Modern Portfolio Website',
            'slug' => 'modern-portfolio-website',
            'short_description' => 'A high performance portfolio website built with Laravel 13.',
            'full_description' => 'Full architectural write-up of the application, styling, and database schema.',
            'category' => 'Full-Stack Web App',
            'status' => 'completed',
            'technologies' => ['Laravel 13', 'PHP 8.3', 'MySQL', 'Bootstrap 5'],
            'live_demo_url' => 'https://example.com/demo',
            'github_url' => 'https://github.com/example/repo',
            'is_featured' => true,
            'is_published' => true,
            'display_order' => 1,
        ];

        $response = $this->actingAs($admin)->post(route('admin.projects.store'), $payload);

        $response->assertRedirect(route('admin.projects.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('projects', [
            'title' => 'Modern Portfolio Website',
            'slug' => 'modern-portfolio-website',
            'category' => 'Full-Stack Web App',
            'status' => 'completed',
            'is_featured' => 1,
            'is_published' => 1,
            'display_order' => 1,
        ]);
    }

    public function test_store_auto_generates_slug_if_not_provided(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'title' => 'Automated DevOps Pipeline Runner',
            'short_description' => 'A continuous deployment runner.',
            'full_description' => 'Complete documentation of pipelines.',
            'category' => 'DevOps',
            'status' => 'in_progress',
        ];

        $response = $this->actingAs($admin)->post(route('admin.projects.store'), $payload);

        $response->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseHas('projects', [
            'title' => 'Automated DevOps Pipeline Runner',
            'slug' => 'automated-devops-pipeline-runner',
        ]);
    }

    public function test_store_validation_fails_on_duplicate_slug(): void
    {
        $admin = User::factory()->admin()->create();

        Project::factory()->create(['slug' => 'unique-project-slug']);

        $payload = [
            'title' => 'Another Project',
            'slug' => 'unique-project-slug',
            'short_description' => 'Testing duplicate slug rejection.',
            'full_description' => 'Long description text.',
            'category' => 'Backend',
            'status' => 'completed',
        ];

        $response = $this->actingAs($admin)->post(route('admin.projects.store'), $payload);

        $response->assertSessionHasErrors(['slug']);
    }

    public function test_admin_can_upload_project_thumbnail(): void
    {
        $admin = User::factory()->admin()->create();

        $fakeImage = UploadedFile::fake()->image('project_cover.jpg', 800, 600)->size(400);

        $payload = [
            'title' => 'Project With Image',
            'slug' => 'project-with-image',
            'short_description' => 'A project with thumbnail upload.',
            'full_description' => 'Details about the project.',
            'category' => 'Design',
            'status' => 'completed',
            'thumbnail' => $fakeImage,
            'image_alt' => 'Cover screenshot',
        ];

        $response = $this->actingAs($admin)->post(route('admin.projects.store'), $payload);

        $response->assertRedirect(route('admin.projects.index'));

        $project = Project::where('slug', 'project-with-image')->first();
        $this->assertNotNull($project);
        $this->assertNotNull($project->thumbnail_path);
        $this->assertFileExists(public_path($project->thumbnail_path));

        // Clean up
        if ($project->thumbnail_path && File::exists(public_path($project->thumbnail_path))) {
            File::delete(public_path($project->thumbnail_path));
        }
    }

    public function test_admin_can_view_project_show_page(): void
    {
        $admin = User::factory()->admin()->create();

        $project = Project::factory()->create([
            'title' => 'Detailed System Preview',
            'category' => 'Cloud',
            'technologies' => ['AWS', 'Docker'],
        ]);

        $response = $this->actingAs($admin)->get(route('admin.projects.show', $project));

        $response->assertStatus(200);
        $response->assertSee('Detailed System Preview');
        $response->assertSee('Project Overview');
        $response->assertSee('AWS');
    }

    public function test_admin_can_view_project_edit_page(): void
    {
        $admin = User::factory()->admin()->create();

        $project = Project::factory()->create([
            'title' => 'Project To Edit',
            'category' => 'Mobile',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.projects.edit', $project));

        $response->assertStatus(200);
        $response->assertSee('Edit: Project To Edit');
        $response->assertSee('Project To Edit');
    }

    public function test_admin_can_update_project(): void
    {
        $admin = User::factory()->admin()->create();

        $project = Project::factory()->create([
            'title' => 'Initial Title',
            'category' => 'Backend',
            'technologies' => ['PHP'],
        ]);

        $payload = [
            'title' => 'Updated Title',
            'slug' => $project->slug,
            'short_description' => 'Updated short description.',
            'full_description' => 'Updated full description.',
            'category' => 'Full-Stack',
            'status' => 'in_progress',
            'technologies' => ['PHP', 'Vue.js'],
            'is_featured' => true,
            'is_published' => true,
            'display_order' => 5,
        ];

        $response = $this->actingAs($admin)->put(route('admin.projects.update', $project), $payload);

        $response->assertRedirect(route('admin.projects.index'));

        $project->refresh();
        $this->assertEquals('Updated Title', $project->title);
        $this->assertEquals('Full-Stack', $project->category);
        $this->assertEquals('in_progress', $project->status);
        $this->assertEquals(['PHP', 'Vue.js'], $project->technologies);
        $this->assertTrue($project->is_featured);
        $this->assertEquals(5, $project->display_order);
    }

    public function test_admin_can_remove_project_thumbnail_on_update(): void
    {
        $admin = User::factory()->admin()->create();

        $fakeImage = UploadedFile::fake()->image('project_to_remove.jpg', 600, 400)->size(200);
        $storedFilename = 'project_' . uniqid() . '.jpg';
        $destinationDir = public_path('uploads/projects');
        File::ensureDirectoryExists($destinationDir);
        $fakeImage->move($destinationDir, $storedFilename);

        $project = Project::factory()->create([
            'thumbnail_path' => 'uploads/projects/' . $storedFilename,
        ]);

        $this->assertFileExists(public_path($project->thumbnail_path));

        $payload = [
            'title' => $project->title,
            'slug' => $project->slug,
            'short_description' => $project->short_description,
            'full_description' => $project->full_description,
            'category' => $project->category,
            'status' => $project->status,
            'remove_thumbnail' => 1,
        ];

        $response = $this->actingAs($admin)->put(route('admin.projects.update', $project), $payload);

        $response->assertRedirect(route('admin.projects.index'));

        $project->refresh();
        $this->assertNull($project->thumbnail_path);
        $this->assertFileDoesNotExist(public_path('uploads/projects/' . $storedFilename));
    }

    public function test_admin_can_delete_project_and_its_image(): void
    {
        $admin = User::factory()->admin()->create();

        $fakeImage = UploadedFile::fake()->image('project_del.jpg', 600, 400)->size(200);
        $storedFilename = 'project_' . uniqid() . '.jpg';
        $destinationDir = public_path('uploads/projects');
        File::ensureDirectoryExists($destinationDir);
        $fakeImage->move($destinationDir, $storedFilename);

        $project = Project::factory()->create([
            'title' => 'Project Will Be Deleted',
            'thumbnail_path' => 'uploads/projects/' . $storedFilename,
        ]);

        $projectId = $project->id;
        $imagePath = public_path($project->thumbnail_path);
        $this->assertFileExists($imagePath);

        $response = $this->actingAs($admin)->delete(route('admin.projects.destroy', $project));

        $response->assertRedirect(route('admin.projects.index'));
        $this->assertDatabaseMissing('projects', ['id' => $projectId]);
        $this->assertFileDoesNotExist($imagePath);
    }

    public function test_project_service_public_queries_exclude_drafts(): void
    {
        $service = app(ProjectService::class);

        // Published projects
        $pub1 = Project::factory()->create(['title' => 'Published 1', 'is_published' => true, 'display_order' => 2]);
        $pub2 = Project::factory()->create(['title' => 'Published 2', 'is_published' => true, 'display_order' => 1, 'is_featured' => true]);

        // Draft projects
        $draft = Project::factory()->draft()->create(['title' => 'Secret Draft', 'slug' => 'secret-draft', 'is_featured' => true]);

        // 1. Published list excludes drafts and respects order
        $published = $service->getPublishedProjects();
        $this->assertTrue($published->contains($pub1));
        $this->assertTrue($published->contains($pub2));
        $this->assertFalse($published->contains($draft));
        $this->assertEquals('Published 2', $published->first()->title); // display_order 1 before 2

        // 2. Featured projects excludes drafts
        $featured = $service->getFeaturedProjects();
        $this->assertTrue($featured->contains($pub2));
        $this->assertFalse($featured->contains($draft));

        // 3. Slug query returns published but rejects draft
        $found = $service->getProjectBySlug('secret-draft');
        $this->assertNull($found);

        $foundPub = $service->getProjectBySlug($pub1->slug);
        $this->assertNotNull($foundPub);
        $this->assertEquals($pub1->id, $foundPub->id);
    }

    public function test_dashboard_displays_accurate_project_count(): void
    {
        $admin = User::factory()->admin()->create();

        Project::factory()->count(3)->create();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Total Projects');
        $response->assertSee('3');
    }
}

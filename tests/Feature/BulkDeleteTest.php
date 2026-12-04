<?php

namespace Tests\Feature;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class BulkDeleteTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'is_admin' => true,
            'email' => 'admin@programmerbrijesh.com',
        ]);

        $this->regularUser = User::factory()->create([
            'is_admin' => false,
            'email' => 'guest@programmerbrijesh.com',
        ]);
    }

    /*
     * |--------------------------------------------------------------------------
     * | Authentication & Authorization Guard Tests
     * |--------------------------------------------------------------------------
     */

    public function test_guest_cannot_bulk_delete_any_module(): void
    {
        $endpoints = [
            route('admin.skills.bulk-destroy'),
            route('admin.projects.bulk-destroy'),
            route('admin.experiences.bulk-destroy'),
            route('admin.educations.bulk-destroy'),
        ];

        foreach ($endpoints as $url) {
            $response = $this->post($url, ['ids' => [1, 2]]);
            $response->assertRedirect(route('admin.login'));
        }
    }

    public function test_non_admin_user_cannot_bulk_delete_any_module(): void
    {
        $endpoints = [
            route('admin.skills.bulk-destroy'),
            route('admin.projects.bulk-destroy'),
            route('admin.experiences.bulk-destroy'),
            route('admin.educations.bulk-destroy'),
        ];

        foreach ($endpoints as $url) {
            $response = $this->actingAs($this->regularUser)->post($url, ['ids' => [1, 2]]);
            $response->assertRedirect(route('admin.login'));
        }
    }

    /*
     * |--------------------------------------------------------------------------
     * | Form Request Validation Tests
     * |--------------------------------------------------------------------------
     */

    public function test_bulk_delete_requires_non_empty_ids_array(): void
    {
        $response = $this->actingAs($this->admin)
            ->from(route('admin.skills.index'))
            ->post(route('admin.skills.bulk-destroy'), ['ids' => []]);

        $response->assertSessionHasErrors('ids');
    }

    public function test_bulk_delete_rejects_invalid_id_types(): void
    {
        $response = $this->actingAs($this->admin)
            ->from(route('admin.skills.index'))
            ->post(route('admin.skills.bulk-destroy'), ['ids' => ['invalid', -5, 0]]);

        $response->assertSessionHasErrors(['ids.0', 'ids.1', 'ids.2']);
    }

    /*
     * |--------------------------------------------------------------------------
     * | 1. Skills Bulk Delete
     * |--------------------------------------------------------------------------
     */

    public function test_admin_can_bulk_delete_selected_skills(): void
    {
        $skill1 = Skill::create([
            'name' => 'Skill Alpha',
            'category' => 'Backend',
            'proficiency_level' => 'Advanced',
            'proficiency_percentage' => 90,
            'is_published' => true,
        ]);

        $skill2 = Skill::create([
            'name' => 'Skill Beta',
            'category' => 'Frontend',
            'proficiency_level' => 'Intermediate',
            'proficiency_percentage' => 75,
            'is_published' => true,
        ]);

        $skillPreserved = Skill::create([
            'name' => 'Skill Preserved',
            'category' => 'Database',
            'proficiency_level' => 'Expert',
            'proficiency_percentage' => 95,
            'is_published' => true,
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.skills.bulk-destroy'), [
                'ids' => [$skill1->id, $skill2->id],
            ]);

        $response->assertRedirect(route('admin.skills.index'));
        $response->assertSessionHas('status', 'Successfully deleted 2 skills.');

        $this->assertDatabaseMissing('skills', ['id' => $skill1->id]);
        $this->assertDatabaseMissing('skills', ['id' => $skill2->id]);
        $this->assertDatabaseHas('skills', ['id' => $skillPreserved->id]);
    }

    /*
     * |--------------------------------------------------------------------------
     * | 2. Projects Bulk Delete & File Handling
     * |--------------------------------------------------------------------------
     */

    public function test_admin_can_bulk_delete_selected_projects_and_associated_files(): void
    {
        // Setup mock files in public/uploads/projects
        $uploadDir = public_path('uploads/projects');
        File::ensureDirectoryExists($uploadDir);

        $file1 = $uploadDir . '/test_thumb_1.jpg';
        $file2 = $uploadDir . '/test_thumb_2.jpg';
        $filePreserved = $uploadDir . '/test_thumb_preserved.jpg';

        file_put_contents($file1, 'fake-image-1');
        file_put_contents($file2, 'fake-image-2');
        file_put_contents($filePreserved, 'fake-image-preserved');

        $proj1 = Project::create([
            'title' => 'Project 1',
            'slug' => 'project-1',
            'short_description' => 'Desc 1',
            'full_description' => 'Full Desc 1',
            'category' => 'Full-Stack',
            'status' => 'Completed',
            'thumbnail_path' => 'uploads/projects/test_thumb_1.jpg',
            'is_published' => true,
        ]);

        $proj2 = Project::create([
            'title' => 'Project 2',
            'slug' => 'project-2',
            'short_description' => 'Desc 2',
            'full_description' => 'Full Desc 2',
            'category' => 'API',
            'status' => 'Completed',
            'thumbnail_path' => 'uploads/projects/test_thumb_2.jpg',
            'is_published' => true,
        ]);

        $projPreserved = Project::create([
            'title' => 'Project Preserved',
            'slug' => 'project-preserved',
            'short_description' => 'Preserved Desc',
            'full_description' => 'Preserved Full Desc',
            'category' => 'Cloud',
            'status' => 'Completed',
            'thumbnail_path' => 'uploads/projects/test_thumb_preserved.jpg',
            'is_published' => true,
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.projects.bulk-destroy'), [
                'ids' => [$proj1->id, $proj2->id],
            ]);

        $response->assertRedirect(route('admin.projects.index'));
        $response->assertSessionHas('status', 'Successfully deleted 2 projects.');

        $this->assertDatabaseMissing('projects', ['id' => $proj1->id]);
        $this->assertDatabaseMissing('projects', ['id' => $proj2->id]);
        $this->assertDatabaseHas('projects', ['id' => $projPreserved->id]);

        // File assertions
        $this->assertFileDoesNotExist($file1);
        $this->assertFileDoesNotExist($file2);
        $this->assertFileExists($filePreserved);

        // Cleanup
        if (File::exists($filePreserved)) {
            File::delete($filePreserved);
        }
    }

    public function test_shared_project_thumbnail_is_not_deleted_if_still_referenced(): void
    {
        $uploadDir = public_path('uploads/projects');
        File::ensureDirectoryExists($uploadDir);

        $sharedFile = $uploadDir . '/test_shared_thumb.jpg';
        file_put_contents($sharedFile, 'shared-thumb');

        $proj1 = Project::create([
            'title' => 'Project Shared 1',
            'slug' => 'project-shared-1',
            'short_description' => 'Desc 1',
            'full_description' => 'Full Desc 1',
            'category' => 'Full-Stack',
            'status' => 'Completed',
            'thumbnail_path' => 'uploads/projects/test_shared_thumb.jpg',
            'is_published' => true,
        ]);

        $proj2 = Project::create([
            'title' => 'Project Shared 2',
            'slug' => 'project-shared-2',
            'short_description' => 'Desc 2',
            'full_description' => 'Full Desc 2',
            'category' => 'Full-Stack',
            'status' => 'Completed',
            'thumbnail_path' => 'uploads/projects/test_shared_thumb.jpg',
            'is_published' => true,
        ]);

        // Delete only proj1
        $this->actingAs($this->admin)
            ->post(route('admin.projects.bulk-destroy'), [
                'ids' => [$proj1->id],
            ]);

        $this->assertDatabaseMissing('projects', ['id' => $proj1->id]);
        $this->assertDatabaseHas('projects', ['id' => $proj2->id]);
        $this->assertFileExists($sharedFile);

        // Cleanup
        if (File::exists($sharedFile)) {
            File::delete($sharedFile);
        }
    }

    /*
     * |--------------------------------------------------------------------------
     * | 3. Experience Bulk Delete & Logo Handling
     * |--------------------------------------------------------------------------
     */

    public function test_admin_can_bulk_delete_selected_experiences(): void
    {
        $uploadDir = public_path('uploads/experiences');
        File::ensureDirectoryExists($uploadDir);

        $logo1 = $uploadDir . '/test_exp_logo_1.png';
        $logoPreserved = $uploadDir . '/test_exp_logo_preserved.png';

        file_put_contents($logo1, 'logo-1');
        file_put_contents($logoPreserved, 'logo-preserved');

        $exp1 = Experience::create([
            'company_name' => 'Company One',
            'job_title' => 'Software Engineer',
            'employment_type' => 'Full-time',
            'work_mode' => 'Remote',
            'start_date' => '2023-01-01',
            'is_current' => true,
            'company_logo_path' => 'uploads/experiences/test_exp_logo_1.png',
            'is_published' => true,
        ]);

        $expPreserved = Experience::create([
            'company_name' => 'Company Preserved',
            'job_title' => 'Senior Engineer',
            'employment_type' => 'Full-time',
            'work_mode' => 'On-site',
            'start_date' => '2021-01-01',
            'end_date' => '2022-12-31',
            'company_logo_path' => 'uploads/experiences/test_exp_logo_preserved.png',
            'is_published' => true,
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.experiences.bulk-destroy'), [
                'ids' => [$exp1->id],
            ]);

        $response->assertRedirect(route('admin.experiences.index'));
        $response->assertSessionHas('status', 'Successfully deleted 1 experience record.');

        $this->assertDatabaseMissing('experiences', ['id' => $exp1->id]);
        $this->assertDatabaseHas('experiences', ['id' => $expPreserved->id]);

        $this->assertFileDoesNotExist($logo1);
        $this->assertFileExists($logoPreserved);

        // Cleanup
        if (File::exists($logoPreserved)) {
            File::delete($logoPreserved);
        }
    }

    /*
     * |--------------------------------------------------------------------------
     * | 4. Education Bulk Delete & Logo Handling
     * |--------------------------------------------------------------------------
     */

    public function test_admin_can_bulk_delete_selected_educations(): void
    {
        $uploadDir = public_path('uploads/educations');
        File::ensureDirectoryExists($uploadDir);

        $logo1 = $uploadDir . '/test_edu_logo_1.png';
        $logoPreserved = $uploadDir . '/test_edu_logo_preserved.png';

        file_put_contents($logo1, 'edu-1');
        file_put_contents($logoPreserved, 'edu-preserved');

        $edu1 = Education::create([
            'institution_name' => 'University One',
            'degree' => 'B.Sc. Computer Science',
            'field_of_study' => 'Software Engineering',
            'education_level' => "Bachelor's",
            'start_date' => '2019-08-01',
            'end_date' => '2023-05-31',
            'institution_logo_path' => 'uploads/educations/test_edu_logo_1.png',
            'is_published' => true,
        ]);

        $eduPreserved = Education::create([
            'institution_name' => 'College Preserved',
            'degree' => 'Diploma',
            'field_of_study' => 'Web Development',
            'education_level' => 'Diploma',
            'start_date' => '2017-08-01',
            'end_date' => '2019-05-31',
            'institution_logo_path' => 'uploads/educations/test_edu_logo_preserved.png',
            'is_published' => true,
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.educations.bulk-destroy'), [
                'ids' => [$edu1->id],
            ]);

        $response->assertRedirect(route('admin.educations.index'));
        $response->assertSessionHas('status', 'Successfully deleted 1 education record.');

        $this->assertDatabaseMissing('educations', ['id' => $edu1->id]);
        $this->assertDatabaseHas('educations', ['id' => $eduPreserved->id]);

        $this->assertFileDoesNotExist($logo1);
        $this->assertFileExists($logoPreserved);

        // Cleanup
        if (File::exists($logoPreserved)) {
            File::delete($logoPreserved);
        }
    }
}

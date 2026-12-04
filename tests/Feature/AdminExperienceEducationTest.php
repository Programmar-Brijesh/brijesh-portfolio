<?php

namespace Tests\Feature;

use App\Models\Education;
use App\Models\Experience;
use App\Models\User;
use App\Services\EducationService;
use App\Services\ExperienceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminExperienceEducationTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        // Clean up test logos created during tests in public/uploads/
        $expDir = public_path('uploads/experiences');
        if (File::isDirectory($expDir)) {
            foreach (File::files($expDir) as $file) {
                if (str_starts_with($file->getFilename(), 'exp_')) {
                    File::delete($file->getRealPath());
                }
            }
        }

        $eduDir = public_path('uploads/educations');
        if (File::isDirectory($eduDir)) {
            foreach (File::files($eduDir) as $file) {
                if (str_starts_with($file->getFilename(), 'edu_')) {
                    File::delete($file->getRealPath());
                }
            }
        }

        parent::tearDown();
    }

    // =========================================================================
    // 1 & 2: Authorization Checks
    // =========================================================================

    public function test_guest_cannot_access_either_module(): void
    {
        $experience = Experience::factory()->create();
        $education = Education::factory()->create();

        // Experience routes
        $this->get(route('admin.experiences.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.experiences.create'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.experiences.store'), [])->assertRedirect(route('admin.login'));
        $this->get(route('admin.experiences.edit', $experience))->assertRedirect(route('admin.login'));
        $this->get(route('admin.experiences.show', $experience))->assertRedirect(route('admin.login'));
        $this->put(route('admin.experiences.update', $experience), [])->assertRedirect(route('admin.login'));
        $this->delete(route('admin.experiences.destroy', $experience))->assertRedirect(route('admin.login'));

        // Education routes
        $this->get(route('admin.educations.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.educations.create'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.educations.store'), [])->assertRedirect(route('admin.login'));
        $this->get(route('admin.educations.edit', $education))->assertRedirect(route('admin.login'));
        $this->get(route('admin.educations.show', $education))->assertRedirect(route('admin.login'));
        $this->put(route('admin.educations.update', $education), [])->assertRedirect(route('admin.login'));
        $this->delete(route('admin.educations.destroy', $education))->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_access_either_module(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $experience = Experience::factory()->create();
        $education = Education::factory()->create();

        $this->actingAs($user)->get(route('admin.experiences.index'))->assertRedirect(route('admin.login'));
        $this->actingAs($user)->get(route('admin.educations.index'))->assertRedirect(route('admin.login'));
        $this->actingAs($user)->post(route('admin.experiences.store'), [])->assertRedirect(route('admin.login'));
        $this->actingAs($user)->post(route('admin.educations.store'), [])->assertRedirect(route('admin.login'));
    }

    // =========================================================================
    // 3, 4, 5: Experience CRUD
    // =========================================================================

    public function test_admin_can_create_experience_record(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'job_title' => 'Senior Backend Engineer',
            'company_name' => 'Innovate Tech Labs',
            'employment_type' => 'Full-time',
            'work_mode' => 'Remote',
            'work_location' => 'Surat, India',
            'short_description' => 'Architected scalable microservices and APIs.',
            'detailed_responsibilities' => 'Led a team of 4 engineers building Laravel services.',
            'technologies' => ['PHP 8.3', 'Laravel 13', 'MySQL', 'Redis'],
            'start_date' => '2023-01-01',
            'end_date' => '2024-06-01',
            'is_current' => 0,
            'company_website' => 'https://innovatetech.example.com',
            'display_order' => 1,
            'is_featured' => 1,
            'is_published' => 1,
        ];

        $response = $this->actingAs($admin)->post(route('admin.experiences.store'), $payload);

        $response->assertRedirect(route('admin.experiences.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('experiences', [
            'job_title' => 'Senior Backend Engineer',
            'company_name' => 'Innovate Tech Labs',
            'employment_type' => 'Full-time',
            'work_mode' => 'Remote',
            'is_featured' => 1,
            'is_published' => 1,
        ]);

        $exp = Experience::where('company_name', 'Innovate Tech Labs')->first();
        $this->assertEquals(['PHP 8.3', 'Laravel 13', 'MySQL', 'Redis'], $exp->technologies);
    }

    public function test_admin_can_update_experience_record(): void
    {
        $admin = User::factory()->admin()->create();

        $experience = Experience::factory()->create([
            'job_title' => 'Junior Developer',
            'company_name' => 'StartUp Inc',
        ]);

        $payload = [
            'job_title' => 'Lead Full-Stack Developer',
            'company_name' => 'StartUp Inc',
            'employment_type' => 'Full-time',
            'work_mode' => 'Hybrid',
            'start_date' => '2022-03-01',
            'end_date' => '2023-12-31',
            'is_current' => 0,
            'technologies' => ['PHP', 'Vue.js'],
            'display_order' => 5,
        ];

        $response = $this->actingAs($admin)->put(route('admin.experiences.update', $experience), $payload);

        $response->assertRedirect(route('admin.experiences.index'));
        $response->assertSessionHas('status');

        $experience->refresh();
        $this->assertEquals('Lead Full-Stack Developer', $experience->job_title);
        $this->assertEquals('Hybrid', $experience->work_mode);
        $this->assertEquals(['PHP', 'Vue.js'], $experience->technologies);
        $this->assertEquals(5, $experience->display_order);
    }

    public function test_admin_can_delete_experience_record(): void
    {
        $admin = User::factory()->admin()->create();

        $experience = Experience::factory()->create([
            'company_name' => 'Obsolete Company',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.experiences.destroy', $experience));

        $response->assertRedirect(route('admin.experiences.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseMissing('experiences', ['id' => $experience->id]);
    }

    // =========================================================================
    // 6, 7, 8: Education CRUD
    // =========================================================================

    public function test_admin_can_create_education_record(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'institution_name' => 'Veer Narmad South Gujarat University',
            'degree' => 'Bachelor of Computer Applications',
            'field_of_study' => 'Computer Applications & Web Software',
            'education_level' => "Bachelor's",
            'location' => 'Surat, Gujarat',
            'start_date' => '2020-07-01',
            'end_date' => '2023-06-30',
            'is_current' => 0,
            'grade' => '8.5 CGPA',
            'description' => 'Specialized in Software Engineering and Database Systems.',
            'institution_website' => 'https://vnsgu.ac.in',
            'display_order' => 1,
            'is_published' => 1,
        ];

        $response = $this->actingAs($admin)->post(route('admin.educations.store'), $payload);

        $response->assertRedirect(route('admin.educations.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('educations', [
            'institution_name' => 'Veer Narmad South Gujarat University',
            'degree' => 'Bachelor of Computer Applications',
            'education_level' => "Bachelor's",
            'grade' => '8.5 CGPA',
            'is_published' => 1,
        ]);
    }

    public function test_admin_can_update_education_record(): void
    {
        $admin = User::factory()->admin()->create();

        $education = Education::factory()->create([
            'degree' => 'Diploma in IT',
        ]);

        $payload = [
            'institution_name' => $education->institution_name,
            'degree' => 'Advanced Diploma in Computer Engineering',
            'field_of_study' => 'Computer Engineering',
            'education_level' => 'Diploma',
            'start_date' => '2018-08-01',
            'end_date' => '2020-05-30',
            'grade' => 'First Class Distinction',
            'display_order' => 3,
        ];

        $response = $this->actingAs($admin)->put(route('admin.educations.update', $education), $payload);

        $response->assertRedirect(route('admin.educations.index'));
        $response->assertSessionHas('status');

        $education->refresh();
        $this->assertEquals('Advanced Diploma in Computer Engineering', $education->degree);
        $this->assertEquals('Diploma', $education->education_level);
        $this->assertEquals('First Class Distinction', $education->grade);
    }

    public function test_admin_can_delete_education_record(): void
    {
        $admin = User::factory()->admin()->create();

        $education = Education::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.educations.destroy', $education));

        $response->assertRedirect(route('admin.educations.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseMissing('educations', ['id' => $education->id]);
    }

    // =========================================================================
    // 9 & 10: Current Employment & Current Study Rules (End Date must be null)
    // =========================================================================

    public function test_current_employment_forces_end_date_to_be_null(): void
    {
        $admin = User::factory()->admin()->create();

        // Pass an end_date while is_current is true
        $payload = [
            'job_title' => 'Lead Architect',
            'company_name' => 'Current Employer Corp',
            'employment_type' => 'Full-time',
            'work_mode' => 'Remote',
            'start_date' => '2023-01-01',
            'end_date' => '2025-01-01', // should be cleared
            'is_current' => 1,
        ];

        $response = $this->actingAs($admin)->post(route('admin.experiences.store'), $payload);

        $response->assertRedirect(route('admin.experiences.index'));

        $record = Experience::where('company_name', 'Current Employer Corp')->first();
        $this->assertNotNull($record);
        $this->assertTrue($record->is_current);
        $this->assertNull($record->end_date);
    }

    public function test_current_study_forces_end_date_to_be_null(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'institution_name' => 'Metropolitan Institute',
            'degree' => 'Master of Science',
            'field_of_study' => 'Artificial Intelligence',
            'education_level' => "Master's",
            'start_date' => '2024-09-01',
            'end_date' => '2026-06-01', // should be cleared
            'is_current' => 1,
        ];

        $response = $this->actingAs($admin)->post(route('admin.educations.store'), $payload);

        $response->assertRedirect(route('admin.educations.index'));

        $record = Education::where('institution_name', 'Metropolitan Institute')->first();
        $this->assertNotNull($record);
        $this->assertTrue($record->is_current);
        $this->assertNull($record->end_date);
    }

    // =========================================================================
    // 11: End Date Validation (End Date must not be earlier than Start Date)
    // =========================================================================

    public function test_end_date_cannot_be_earlier_than_start_date_in_experience(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'job_title' => 'Software Engineer',
            'company_name' => 'Time Travelers Ltd',
            'employment_type' => 'Full-time',
            'work_mode' => 'On-site',
            'start_date' => '2023-05-01',
            'end_date' => '2022-01-01', // Invalid: earlier than start date!
            'is_current' => 0,
        ];

        $response = $this->actingAs($admin)->post(route('admin.experiences.store'), $payload);

        $response->assertSessionHasErrors(['end_date']);
    }

    public function test_end_date_cannot_be_earlier_than_start_date_in_education(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'institution_name' => 'Quantum College',
            'degree' => 'Bachelor of Science',
            'field_of_study' => 'Physics',
            'education_level' => "Bachelor's",
            'start_date' => '2021-08-01',
            'end_date' => '2020-05-01', // Invalid: earlier than start date!
            'is_current' => 0,
        ];

        $response = $this->actingAs($admin)->post(route('admin.educations.store'), $payload);

        $response->assertSessionHasErrors(['end_date']);
    }

    // =========================================================================
    // 12: Multiple Technologies Storage
    // =========================================================================

    public function test_multiple_technologies_are_stored_and_cast_correctly(): void
    {
        $admin = User::factory()->admin()->create();

        $techs = ['Laravel 13', 'PHP 8.3', 'MySQL', 'Docker', 'REST API', 'Redis'];

        $payload = [
            'job_title' => 'Full-Stack Developer',
            'company_name' => 'CloudTech Systems',
            'employment_type' => 'Full-time',
            'work_mode' => 'Remote',
            'start_date' => '2022-01-01',
            'is_current' => 1,
            'technologies' => $techs,
        ];

        $this->actingAs($admin)->post(route('admin.experiences.store'), $payload);

        $exp = Experience::where('company_name', 'CloudTech Systems')->first();
        $this->assertIsArray($exp->technologies);
        $this->assertEquals($techs, $exp->technologies);
    }

    // =========================================================================
    // 13 & 14: Public Queries, Exclusion of Drafts & Ordering
    // =========================================================================

    public function test_draft_records_are_excluded_from_public_queries(): void
    {
        $expService = app(ExperienceService::class);
        $eduService = app(EducationService::class);

        $pubExp = Experience::factory()->create(['is_published' => true]);
        $draftExp = Experience::factory()->draft()->create(['is_featured' => true]);

        $pubEdu = Education::factory()->create(['is_published' => true]);
        $draftEdu = Education::factory()->draft()->create();

        // Check experience public service
        $publicExperiences = $expService->getPublishedExperiences();
        $this->assertTrue($publicExperiences->contains($pubExp));
        $this->assertFalse($publicExperiences->contains($draftExp));

        $featuredExperiences = $expService->getFeaturedExperiences();
        $this->assertFalse($featuredExperiences->contains($draftExp));

        // Check education public service
        $publicEducations = $eduService->getPublishedEducations();
        $this->assertTrue($publicEducations->contains($pubEdu));
        $this->assertFalse($publicEducations->contains($draftEdu));
    }

    public function test_published_records_are_ordered_correctly(): void
    {
        $expService = app(ExperienceService::class);
        $eduService = app(EducationService::class);

        // Experience: display_order priority
        $exp1 = Experience::factory()->create(['company_name' => 'Company A', 'display_order' => 10, 'is_published' => true]);
        $exp2 = Experience::factory()->create(['company_name' => 'Company B', 'display_order' => 5, 'is_published' => true]);

        $orderedExps = $expService->getPublishedExperiences();
        $this->assertEquals('Company B', $orderedExps->first()->company_name); // lower display_order first

        // Education: display_order priority
        $edu1 = Education::factory()->create(['institution_name' => 'Uni A', 'display_order' => 20, 'is_published' => true]);
        $edu2 = Education::factory()->create(['institution_name' => 'Uni B', 'display_order' => 2, 'is_published' => true]);

        $orderedEdus = $eduService->getPublishedEducations();
        $this->assertEquals('Uni B', $orderedEdus->first()->institution_name);
    }

    // =========================================================================
    // 15: Logo Upload, Replacement, and Safe Deletion
    // =========================================================================

    public function test_company_logo_upload_replacement_and_deletion(): void
    {
        $admin = User::factory()->admin()->create();

        $fakeLogo = UploadedFile::fake()->image('company_logo.png', 200, 200)->size(150);

        $payload = [
            'job_title' => 'Software Engineer',
            'company_name' => 'Branded Corp',
            'employment_type' => 'Full-time',
            'work_mode' => 'On-site',
            'start_date' => '2023-01-01',
            'is_current' => 1,
            'company_logo' => $fakeLogo,
        ];

        // 1. Upload Logo
        $this->actingAs($admin)->post(route('admin.experiences.store'), $payload);

        $exp = Experience::where('company_name', 'Branded Corp')->first();
        $this->assertNotNull($exp->company_logo_path);
        $firstLogoFullPath = public_path($exp->company_logo_path);
        $this->assertFileExists($firstLogoFullPath);

        // 2. Replace Logo
        $newLogo = UploadedFile::fake()->image('new_logo.webp', 300, 300)->size(200);
        $updatePayload = [
            'job_title' => 'Software Engineer',
            'company_name' => 'Branded Corp',
            'employment_type' => 'Full-time',
            'work_mode' => 'On-site',
            'start_date' => '2023-01-01',
            'is_current' => 1,
            'company_logo' => $newLogo,
        ];

        $this->actingAs($admin)->put(route('admin.experiences.update', $exp), $updatePayload);

        $exp->refresh();
        $secondLogoFullPath = public_path($exp->company_logo_path);
        $this->assertFileExists($secondLogoFullPath);
        $this->assertFileDoesNotExist($firstLogoFullPath); // Old logo safely deleted

        // 3. Delete Record cleans up current logo
        $this->actingAs($admin)->delete(route('admin.experiences.destroy', $exp));
        $this->assertFileDoesNotExist($secondLogoFullPath);
    }

    public function test_institution_logo_upload_replacement_and_deletion(): void
    {
        $admin = User::factory()->admin()->create();

        $fakeLogo = UploadedFile::fake()->image('uni_seal.jpg', 200, 200)->size(150);

        $payload = [
            'institution_name' => 'Elite Academy',
            'degree' => 'B.Sc.',
            'field_of_study' => 'Math',
            'education_level' => "Bachelor's",
            'start_date' => '2019-01-01',
            'end_date' => '2022-01-01',
            'is_current' => 0,
            'institution_logo' => $fakeLogo,
        ];

        // 1. Upload Logo
        $this->actingAs($admin)->post(route('admin.educations.store'), $payload);

        $edu = Education::where('institution_name', 'Elite Academy')->first();
        $this->assertNotNull($edu->institution_logo_path);
        $logoPath = public_path($edu->institution_logo_path);
        $this->assertFileExists($logoPath);

        // 2. Remove Logo via checkbox
        $this->actingAs($admin)->put(route('admin.educations.update', $edu), [
            'institution_name' => 'Elite Academy',
            'degree' => 'B.Sc.',
            'field_of_study' => 'Math',
            'education_level' => "Bachelor's",
            'start_date' => '2019-01-01',
            'is_current' => 1,
            'remove_logo' => 1,
        ]);

        $edu->refresh();
        $this->assertNull($edu->institution_logo_path);
        $this->assertFileDoesNotExist($logoPath);
    }
}


<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\User;
use App\Services\ProfileService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        // Clean up test images in public/uploads/profile/ created during tests
        $uploadDir = public_path('uploads/profile');
        if (File::isDirectory($uploadDir)) {
            $files = File::files($uploadDir);
            foreach ($files as $file) {
                if (str_starts_with($file->getFilename(), 'profile_test_')) {
                    File::delete($file->getRealPath());
                }
            }
        }

        // Clean up test branding logos in public/uploads/branding/ created during tests
        $brandingDir = public_path('uploads/branding');
        if (File::isDirectory($brandingDir)) {
            $files = File::files($brandingDir);
            foreach ($files as $file) {
                if (str_starts_with($file->getFilename(), 'logo_')) {
                    File::delete($file->getRealPath());
                }
            }
        }

        parent::tearDown();
    }

    public function test_guest_cannot_access_profile_settings(): void
    {
        $response = $this->get(route('admin.profile.edit'));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_access_profile_settings(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->get(route('admin.profile.edit'));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_open_profile_settings(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.profile.edit'));

        $response->assertStatus(200);
        $response->assertSee('Portfolio Profile Settings');
        $response->assertSee('Personal Information');
        $response->assertSee('Hero Section Content');
        $response->assertSee('About Section Narrative');
        $response->assertSee('Social & Professional Links', false);
        $response->assertDontSee('Navbar Branding');
        $response->assertDontSee('navbar_logo');
        $response->assertSee('Save Changes');
    }

    public function test_admin_can_update_profile_information(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'full_name' => 'Brijesh Sharma',
            'professional_title' => 'Senior Cloud Architect & PHP Specialist',
            'email' => 'brijesh@programmerbrijesh.com',
            'phone' => '+91 9123456789',
            'location' => 'Bengaluru, India',
            'availability_status' => 'Immediately available',
            'hero_heading' => 'Crafting High-Performance Systems',
            'hero_intro' => 'Hello, I am Brijesh Sharma',
            'hero_description' => 'Architecting resilient cloud solutions.',
            'hero_primary_cta_text' => 'Explore Portfolio',
            'hero_primary_cta_url' => '#projects',
            'hero_secondary_cta_text' => 'Get in Touch',
            'hero_secondary_cta_url' => '#contact',
            'about_heading' => 'Systems Engineer & Open-Source Contributor',
            'about_description' => 'Deeply passionate about scalable distributed architectures.',
            'about_biography' => 'Experienced in high-throughput enterprise systems.',
            'github_url' => 'https://github.com/brijesh',
            'linkedin_url' => 'https://linkedin.com/in/brijesh',
            'instagram_url' => 'https://instagram.com/brijesh',
            'youtube_url' => 'https://youtube.com/@brijesh',
            'website_url' => 'https://brijesh.dev',
        ];

        $response = $this->actingAs($admin)->put(route('admin.profile.update'), $payload);

        $response->assertRedirect(route('admin.profile.edit'));
        $response->assertSessionHas('status', 'Profile information updated successfully.');

        $this->assertDatabaseHas('profiles', [
            'full_name' => 'Brijesh Sharma',
            'professional_title' => 'Senior Cloud Architect & PHP Specialist',
            'email' => 'brijesh@programmerbrijesh.com',
            'location' => 'Bengaluru, India',
            'availability_status' => 'Immediately available',
            'hero_heading' => 'Crafting High-Performance Systems',
            'about_heading' => 'Systems Engineer & Open-Source Contributor',
        ]);
    }

    public function test_validation_rejects_invalid_input(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->put(route('admin.profile.update'), [
            'full_name' => '',
            'email' => 'not-an-email',
            'github_url' => 'not-a-valid-url',
            'linkedin_url' => 'invalid-url',
        ]);

        $response->assertSessionHasErrors(['full_name', 'professional_title', 'email', 'availability_status', 'hero_heading', 'hero_intro', 'about_heading', 'about_description', 'github_url', 'linkedin_url']);
    }

    public function test_optional_social_links_can_remain_empty(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'full_name' => 'Programmer Brijesh',
            'professional_title' => 'Software Engineer',
            'email' => 'admin@programmerbrijesh.com',
            'phone' => null,
            'location' => 'India',
            'availability_status' => 'Open to Work',
            'hero_heading' => 'Hero Heading Test',
            'hero_intro' => 'Hero Intro Test',
            'hero_description' => null,
            'hero_primary_cta_text' => null,
            'hero_primary_cta_url' => null,
            'hero_secondary_cta_text' => null,
            'hero_secondary_cta_url' => null,
            'about_heading' => 'About Heading Test',
            'about_description' => 'About Description Test Content',
            'about_biography' => null,
            'github_url' => null,
            'linkedin_url' => null,
            'instagram_url' => null,
            'youtube_url' => null,
            'website_url' => null,
        ];

        $response = $this->actingAs($admin)->put(route('admin.profile.update'), $payload);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('profiles', [
            'github_url' => null,
            'linkedin_url' => null,
            'website_url' => null,
        ]);
    }

    public function test_profile_image_upload_works(): void
    {
        $admin = User::factory()->admin()->create();

        $file = UploadedFile::fake()->image('profile_test_avatar.jpg', 400, 400)->size(500);

        $payload = [
            'full_name' => 'Programmer Brijesh',
            'professional_title' => 'Software Engineer',
            'email' => 'admin@programmerbrijesh.com',
            'location' => 'India',
            'availability_status' => 'Available',
            'hero_heading' => 'Heading',
            'hero_intro' => 'Intro',
            'about_heading' => 'About',
            'about_description' => 'Description',
            'profile_image' => $file,
        ];

        $response = $this->actingAs($admin)->put(route('admin.profile.update'), $payload);

        $response->assertSessionHasNoErrors();

        $profile = Profile::getSingleton();
        $this->assertNotNull($profile->profile_image_path);
        $this->assertStringStartsWith('uploads/profile/profile_', $profile->profile_image_path);
        $this->assertFileExists(public_path($profile->profile_image_path));

        // Clean up uploaded test file
        File::delete(public_path($profile->profile_image_path));
    }

    public function test_invalid_image_upload_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();

        // Upload a non-image file
        $txtFile = UploadedFile::fake()->create('malicious.php.txt', 100, 'text/plain');

        $payload = [
            'full_name' => 'Programmer Brijesh',
            'professional_title' => 'Software Engineer',
            'email' => 'admin@programmerbrijesh.com',
            'location' => 'India',
            'availability_status' => 'Available',
            'hero_heading' => 'Heading',
            'hero_intro' => 'Intro',
            'about_heading' => 'About',
            'about_description' => 'Description',
            'profile_image' => $txtFile,
        ];

        $response = $this->actingAs($admin)->put(route('admin.profile.update'), $payload);

        $response->assertSessionHasErrors('profile_image');
    }

    public function test_existing_image_replacement_deletes_previous_image(): void
    {
        $admin = User::factory()->admin()->create();

        // 1st image
        $firstImage = UploadedFile::fake()->image('first_image.png', 200, 200);
        $this->actingAs($admin)->put(route('admin.profile.update'), [
            'full_name' => 'Programmer Brijesh',
            'professional_title' => 'Software Engineer',
            'email' => 'admin@programmerbrijesh.com',
            'location' => 'India',
            'availability_status' => 'Available',
            'hero_heading' => 'Heading',
            'hero_intro' => 'Intro',
            'about_heading' => 'About',
            'about_description' => 'Description',
            'profile_image' => $firstImage,
        ]);

        $profile = Profile::getSingleton();
        $firstImagePath = $profile->profile_image_path;
        $this->assertFileExists(public_path($firstImagePath));

        // 2nd image replacement
        $secondImage = UploadedFile::fake()->image('second_image.webp', 300, 300);
        $this->actingAs($admin)->put(route('admin.profile.update'), [
            'full_name' => 'Programmer Brijesh',
            'professional_title' => 'Software Engineer',
            'email' => 'admin@programmerbrijesh.com',
            'location' => 'India',
            'availability_status' => 'Available',
            'hero_heading' => 'Heading',
            'hero_intro' => 'Intro',
            'about_heading' => 'About',
            'about_description' => 'Description',
            'profile_image' => $secondImage,
        ]);

        $profile->refresh();
        $secondImagePath = $profile->profile_image_path;

        // Old file must be deleted, new file must exist
        $this->assertFileDoesNotExist(public_path($firstImagePath));
        $this->assertFileExists(public_path($secondImagePath));

        // Clean up
        File::delete(public_path($secondImagePath));
    }

    public function test_image_removal_checkbox_removes_existing_image(): void
    {
        $admin = User::factory()->admin()->create();

        $image = UploadedFile::fake()->image('test_remove.jpg', 200, 200);
        $this->actingAs($admin)->put(route('admin.profile.update'), [
            'full_name' => 'Programmer Brijesh',
            'professional_title' => 'Software Engineer',
            'email' => 'admin@programmerbrijesh.com',
            'location' => 'India',
            'availability_status' => 'Available',
            'hero_heading' => 'Heading',
            'hero_intro' => 'Intro',
            'about_heading' => 'About',
            'about_description' => 'Description',
            'profile_image' => $image,
        ]);

        $profile = Profile::getSingleton();
        $imagePath = $profile->profile_image_path;
        $this->assertFileExists(public_path($imagePath));

        // Check remove_profile_image
        $this->actingAs($admin)->put(route('admin.profile.update'), [
            'full_name' => 'Programmer Brijesh',
            'professional_title' => 'Software Engineer',
            'email' => 'admin@programmerbrijesh.com',
            'location' => 'India',
            'availability_status' => 'Available',
            'hero_heading' => 'Heading',
            'hero_intro' => 'Intro',
            'about_heading' => 'About',
            'about_description' => 'Description',
            'remove_profile_image' => '1',
        ]);

        $profile->refresh();
        $this->assertNull($profile->profile_image_path);
        $this->assertFileDoesNotExist(public_path($imagePath));
    }

    public function test_only_one_profile_record_can_exist_as_singleton(): void
    {
        Profile::getSingleton();
        $this->assertEquals(1, Profile::count());

        // Attempting to create another profile with is_singleton=true violates unique constraint
        $this->expectException(\Illuminate\Database\QueryException::class);
        Profile::create([
            'is_singleton' => true,
            'full_name' => 'Duplicate Record',
            'professional_title' => 'Tester',
            'email' => 'duplicate@example.com',
            'location' => 'Earth',
            'availability_status' => 'Busy',
            'hero_heading' => 'Test',
            'hero_intro' => 'Test',
            'about_heading' => 'Test',
            'about_description' => 'Test',
        ]);
    }

    public function test_profile_information_persists_after_updating(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->put(route('admin.profile.update'), [
            'full_name' => 'Updated Persistence Test',
            'professional_title' => 'Lead Architect',
            'email' => 'persistent@example.com',
            'location' => 'Remote',
            'availability_status' => 'Contract Only',
            'hero_heading' => 'Persistent Hero',
            'hero_intro' => 'Persistent Intro',
            'about_heading' => 'Persistent About',
            'about_description' => 'Persistent Description',
        ]);

        // Clear in-memory service cache and re-fetch from database
        app(ProfileService::class)->clearCache();
        $fetched = Profile::getProfile();

        $this->assertEquals('Updated Persistence Test', $fetched->full_name);
        $this->assertEquals('Lead Architect', $fetched->professional_title);
        $this->assertEquals('persistent@example.com', $fetched->email);
        $this->assertEquals('Persistent Hero', $fetched->hero_heading);
    }

    public function test_navbar_branding_is_removed_from_profile_settings(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.profile.edit'));

        $response->assertStatus(200);
        $response->assertDontSee('Navbar Branding');
        $response->assertDontSee('navbar_logo');
        $response->assertDontSee('remove_navbar_logo');
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminWebsiteSettingTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        $brandingDir = public_path('uploads/branding');
        if (File::isDirectory($brandingDir)) {
            $files = File::files($brandingDir);
            foreach ($files as $file) {
                if (
                    str_starts_with($file->getFilename(), 'test_') ||
                    str_starts_with($file->getFilename(), 'nav_logo_') ||
                    str_starts_with($file->getFilename(), 'favicon_') ||
                    str_starts_with($file->getFilename(), 'footer_logo_')
                ) {
                    File::delete($file->getRealPath());
                }
            }
        }

        parent::tearDown();
    }

    public function test_guest_cannot_access_website_settings(): void
    {
        $response = $this->get(route('admin.website-settings.edit'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_access_website_settings(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->get(route('admin.website-settings.edit'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_website_settings_page(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $settings = WebsiteSetting::getSingleton();

        $response = $this->actingAs($admin)->get(route('admin.website-settings.edit'));

        $response->assertStatus(200);
        $response->assertSee('Website Configuration');
        $response->assertSee('Website Identity');
        $response->assertSee('Navbar Logo');
        $response->assertSee('Browser Favicon');
        $response->assertSee('Optional Footer Logo');
        $response->assertSee($settings->website_name);
        $response->assertSee($settings->navbar_brand_text);
    }

    public function test_admin_can_update_text_settings(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->put(route('admin.website-settings.update'), [
            'website_name' => 'Brijesh Cloud Portfolio',
            'navbar_brand_text' => 'BRIJESH.DEV',
            'footer_brand_text' => 'BRIJESH CLOUD LABS',
        ]);

        $response->assertRedirect(route('admin.website-settings.edit'));
        $response->assertSessionHas('success');

        $settings = WebsiteSetting::getSingleton();
        $this->assertEquals('Brijesh Cloud Portfolio', $settings->website_name);
        $this->assertEquals('BRIJESH.DEV', $settings->navbar_brand_text);
        $this->assertEquals('BRIJESH CLOUD LABS', $settings->footer_brand_text);
    }

    public function test_validation_rejects_empty_required_fields(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->put(route('admin.website-settings.update'), [
            'website_name' => '',
            'navbar_brand_text' => '',
        ]);

        $response->assertSessionHasErrors(['website_name', 'navbar_brand_text']);
    }

    public function test_validation_rejects_invalid_file_types(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $invalidFile = UploadedFile::fake()->create('malicious.pdf', 500, 'application/pdf');

        $response = $this->actingAs($admin)->put(route('admin.website-settings.update'), [
            'website_name' => 'Valid Name',
            'navbar_brand_text' => 'Valid Brand',
            'navbar_logo' => $invalidFile,
            'favicon' => $invalidFile,
            'footer_logo' => $invalidFile,
        ]);

        $response->assertSessionHasErrors(['navbar_logo', 'favicon', 'footer_logo']);
    }

    public function test_validation_rejects_files_exceeding_two_megabytes(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $largeFile = UploadedFile::fake()->create('large_logo.png', 2500, 'image/png');

        $response = $this->actingAs($admin)->put(route('admin.website-settings.update'), [
            'website_name' => 'Valid Name',
            'navbar_brand_text' => 'Valid Brand',
            'navbar_logo' => $largeFile,
        ]);

        $response->assertSessionHasErrors(['navbar_logo']);
    }

    public function test_admin_can_upload_replace_and_remove_navbar_logo(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // 1. Upload logo
        $logo1 = UploadedFile::fake()->image('logo1.png', 100, 100)->size(150);
        $this->actingAs($admin)->put(route('admin.website-settings.update'), [
            'website_name' => 'Test Site',
            'navbar_brand_text' => 'Test Brand',
            'navbar_logo' => $logo1,
        ]);

        $settings = WebsiteSetting::getSingleton();
        $this->assertNotNull($settings->navbar_logo_path);
        $path1 = public_path($settings->navbar_logo_path);
        $this->assertFileExists($path1);

        // 2. Replace logo with WebP
        $logo2 = UploadedFile::fake()->image('logo2.webp', 120, 120)->size(200);
        $this->actingAs($admin)->put(route('admin.website-settings.update'), [
            'website_name' => 'Test Site',
            'navbar_brand_text' => 'Test Brand',
            'navbar_logo' => $logo2,
        ]);

        $settings->refresh();
        $path2 = public_path($settings->navbar_logo_path);
        $this->assertFileExists($path2);
        $this->assertFileDoesNotExist($path1); // Old file deleted

        // 3. Remove logo
        $this->actingAs($admin)->put(route('admin.website-settings.update'), [
            'website_name' => 'Test Site',
            'navbar_brand_text' => 'Test Brand',
            'remove_navbar_logo' => '1',
        ]);

        $settings->refresh();
        $this->assertNull($settings->navbar_logo_path);
        $this->assertFileDoesNotExist($path2);
    }

    public function test_admin_can_upload_replace_and_remove_favicon(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // 1. Upload favicon
        $favicon1 = UploadedFile::fake()->create('custom_favicon.ico', 32, 'image/x-icon');
        $this->actingAs($admin)->put(route('admin.website-settings.update'), [
            'website_name' => 'Test Site',
            'navbar_brand_text' => 'Test Brand',
            'favicon' => $favicon1,
        ]);

        $settings = WebsiteSetting::getSingleton();
        $this->assertNotNull($settings->favicon_path);
        $path1 = public_path($settings->favicon_path);
        $this->assertFileExists($path1);

        // 2. Replace with PNG favicon
        $favicon2 = UploadedFile::fake()->image('favicon2.png', 64, 64)->size(50);
        $this->actingAs($admin)->put(route('admin.website-settings.update'), [
            'website_name' => 'Test Site',
            'navbar_brand_text' => 'Test Brand',
            'favicon' => $favicon2,
        ]);

        $settings->refresh();
        $path2 = public_path($settings->favicon_path);
        $this->assertFileExists($path2);
        $this->assertFileDoesNotExist($path1);

        // 3. Remove favicon
        $this->actingAs($admin)->put(route('admin.website-settings.update'), [
            'website_name' => 'Test Site',
            'navbar_brand_text' => 'Test Brand',
            'remove_favicon' => '1',
        ]);

        $settings->refresh();
        $this->assertNull($settings->favicon_path);
        $this->assertFileDoesNotExist($path2);
    }

    public function test_public_website_reflects_updated_website_configuration(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Create branding files
        $uploadDir = public_path('uploads/branding');
        if (! File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $navLogoPath = $uploadDir . '/test_nav_logo.png';
        file_put_contents($navLogoPath, 'nav-logo-test');

        $faviconPath = $uploadDir . '/test_custom_fav.png';
        file_put_contents($faviconPath, 'favicon-test');

        $footerLogoPath = $uploadDir . '/test_footer_logo.png';
        file_put_contents($footerLogoPath, 'footer-logo-test');

        $settings = WebsiteSetting::getSingleton();
        $settings->update([
            'website_name' => 'Quantum Architecture Lab',
            'navbar_brand_text' => 'QUANTUM LAB',
            'navbar_logo_path' => 'uploads/branding/test_nav_logo.png',
            'favicon_path' => 'uploads/branding/test_custom_fav.png',
            'footer_logo_path' => 'uploads/branding/test_footer_logo.png',
            'footer_brand_text' => 'QUANTUM LAB CORP',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);

        // 1. Browser title uses Website Name
        $response->assertSee('(@Quantum Architecture Lab)', false);

        // 2. Navbar Logo and Brand Text
        $response->assertSee(asset('uploads/branding/test_nav_logo.png'));
        $response->assertSee('QUANTUM LAB');

        // 3. Browser Favicon in head
        $response->assertSee(asset('uploads/branding/test_custom_fav.png'));

        // 4. Footer Logo and Brand Text
        $response->assertSee(asset('uploads/branding/test_footer_logo.png'));
        $response->assertSee('QUANTUM LAB CORP');

        // Clean up
        File::delete([$navLogoPath, $faviconPath, $footerLogoPath]);
    }

    public function test_empty_optional_fields_render_safely_without_broken_images(): void
    {
        $settings = WebsiteSetting::getSingleton();
        $settings->update([
            'website_name' => 'Minimal Portfolio',
            'navbar_brand_text' => 'MINIMAL',
            'navbar_logo_path' => null,
            'favicon_path' => null,
            'footer_logo_path' => null,
            'footer_brand_text' => null,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('MINIMAL');
        // Default monogram PB is shown instead of broken img
        $response->assertSee('brand-monogram');
        // Default favicon is linked
        $response->assertSee(asset('favicon.ico'));
    }
}

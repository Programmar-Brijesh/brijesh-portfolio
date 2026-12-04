<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\SeoSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminSeoTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        // Clean up test images in public/uploads/seo/ created during tests
        $uploadDir = public_path('uploads/seo');
        if (File::isDirectory($uploadDir)) {
            $files = File::files($uploadDir);
            foreach ($files as $file) {
                if (str_starts_with($file->getFilename(), 'seo_og_test_') || str_starts_with($file->getFilename(), 'seo_tw_test_')) {
                    File::delete($file->getRealPath());
                }
            }
        }

        parent::tearDown();
    }

    public function test_guest_cannot_access_seo_settings(): void
    {
        $response = $this->get(route('admin.seo.edit'));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_access_seo_settings(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->get(route('admin.seo.edit'));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_open_seo_settings(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        Profile::create([
            'is_singleton' => true,
            'full_name' => 'Brijesh Verma',
            'professional_title' => 'Full Stack Developer',
            'email' => 'brijesh@example.com',
            'about_description' => 'Passionate developer building high-performance web applications.',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.seo.edit'));

        $response->assertOk();
        $response->assertViewIs('admin.seo.edit');
        $response->assertSee('SEO & Social Meta Management');
        $response->assertSee('Search Engine Metadata');
        $response->assertSee('Google SERP Preview');
        $response->assertSee('Social Media & Open Graph Cards');
        $response->assertSee('SEO Health Checklist');
        $response->assertSee('Personal Brand Connection');
        $response->assertSee('Structured Data (JSON-LD)');
        $response->assertSee('Brijesh Verma');
    }

    public function test_admin_can_update_seo_text_metadata(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->put(route('admin.seo.update'), [
            'page_title' => 'Brijesh Verma | Full Stack Engineer Portfolio',
            'meta_description' => 'Welcome to Brijesh Verma portfolio, showcasing full stack Laravel and modern frontend projects.',
            'focus_keyword' => 'Brijesh Verma',
            'secondary_keywords' => 'Programmer Brijesh, Laravel, Vue, Full Stack',
            'robots_index' => '1',
            'robots_follow' => '1',
            'og_title' => 'Brijesh Verma - Web Applications Specialist',
            'og_description' => 'Browse custom digital projects and developer tools crafted by Brijesh Verma.',
            'twitter_card' => 'summary_large_image',
            'twitter_title' => 'Brijesh Verma (@Programmer Brijesh)',
            'twitter_description' => 'Official developer portfolio of Brijesh Verma.',
        ]);

        $response->assertRedirect(route('admin.seo.edit'));
        $response->assertSessionHas('success');

        $seo = SeoSetting::first();
        $this->assertNotNull($seo);
        $this->assertTrue($seo->is_singleton);
        $this->assertSame('Brijesh Verma | Full Stack Engineer Portfolio', $seo->page_title);
        $this->assertSame('Welcome to Brijesh Verma portfolio, showcasing full stack Laravel and modern frontend projects.', $seo->meta_description);
        $this->assertSame('Brijesh Verma', $seo->focus_keyword);
        $this->assertIsArray($seo->secondary_keywords);
        $this->assertContains('Programmer Brijesh', $seo->secondary_keywords);
        $this->assertTrue($seo->robots_index);
        $this->assertTrue($seo->robots_follow);
        $this->assertSame('summary_large_image', $seo->twitter_card);
    }

    public function test_admin_can_upload_and_delete_og_image(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $fakeOg = UploadedFile::fake()->image('seo_og_test_sample.png', 1200, 630);

        $response = $this->actingAs($admin)->put(route('admin.seo.update'), [
            'page_title' => 'Brijesh Verma Portfolio',
            'meta_description' => 'Full stack developer portfolio with projects and skills.',
            'robots_index' => '1',
            'robots_follow' => '1',
            'twitter_card' => 'summary_large_image',
            'og_image' => $fakeOg,
        ]);

        $response->assertRedirect(route('admin.seo.edit'));
        $response->assertSessionHas('success');

        $seo = SeoSetting::first();
        $this->assertNotNull($seo->og_image_path);
        $this->assertFileExists(public_path($seo->og_image_path));
        $this->assertStringContainsString('seo_og_', $seo->og_image_path);

        $oldPath = $seo->og_image_path;

        // Now remove the OG image
        $removeResponse = $this->actingAs($admin)->put(route('admin.seo.update'), [
            'page_title' => 'Brijesh Verma Portfolio',
            'meta_description' => 'Full stack developer portfolio with projects and skills.',
            'robots_index' => '1',
            'robots_follow' => '1',
            'twitter_card' => 'summary_large_image',
            'remove_og_image' => '1',
        ]);

        $removeResponse->assertRedirect(route('admin.seo.edit'));
        $seo->refresh();
        $this->assertNull($seo->og_image_path);
        $this->assertFileDoesNotExist(public_path($oldPath));
    }

    public function test_validation_rejects_oversized_image_and_invalid_card_type(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // File exceeding 2MB (e.g. 3MB = 3072 KB)
        $oversizedFile = UploadedFile::fake()->create('large_image.png', 3072, 'image/png');

        $response = $this->actingAs($admin)->put(route('admin.seo.update'), [
            'page_title' => 'Test',
            'meta_description' => 'Test',
            'twitter_card' => 'invalid_card_choice',
            'og_image' => $oversizedFile,
        ]);

        $response->assertSessionHasErrors(['og_image', 'twitter_card']);
    }

    public function test_deindexing_toggles_robots_txt_sitemap_and_meta_tags(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Disable indexing
        $this->actingAs($admin)->put(route('admin.seo.update'), [
            'page_title' => 'Private Mode Portfolio',
            'meta_description' => 'Portfolio temporarily not indexed.',
            'robots_index' => '0',
            'robots_follow' => '0',
            'twitter_card' => 'summary_large_image',
        ]);

        // 1. robots.txt should block crawling
        $robotsRes = $this->get('/robots.txt');
        $robotsRes->assertOk();
        $this->assertStringContainsString('Disallow: /', $robotsRes->getContent());

        // 2. sitemap.xml should omit URL
        $sitemapRes = $this->get('/sitemap.xml');
        $sitemapRes->assertOk();
        $this->assertStringNotContainsString('<loc>', $sitemapRes->getContent());

        // 3. Homepage should output noindex
        $homeRes = $this->get('/');
        $homeRes->assertOk();
        $this->assertStringContainsString('noindex, nofollow', $homeRes->getContent());

        // Re-enable indexing
        $this->actingAs($admin)->put(route('admin.seo.update'), [
            'page_title' => 'Public Portfolio',
            'meta_description' => 'Portfolio indexed for search engines.',
            'robots_index' => '1',
            'robots_follow' => '1',
            'twitter_card' => 'summary_large_image',
        ]);

        // Check robots.txt allows
        $robotsRes = $this->get('/robots.txt');
        $robotsRes->assertOk();
        $this->assertStringContainsString('Allow: /', $robotsRes->getContent());

        // Check homepage contains index, follow
        $homeRes = $this->get('/');
        $homeRes->assertOk();
        $this->assertStringContainsString('index, follow', $homeRes->getContent());
    }

    public function test_public_homepage_uses_seo_setting_overrides(): void
    {
        Profile::create([
            'is_singleton' => true,
            'full_name' => 'Brijesh Verma',
            'professional_title' => 'Software Engineer',
            'about_description' => 'Default about description from profile.',
        ]);

        SeoSetting::create([
            'is_singleton' => true,
            'page_title' => 'Custom Override SEO Title',
            'meta_description' => 'Custom override SEO meta description.',
            'og_title' => 'Custom OG Title',
            'og_description' => 'Custom OG Description',
            'robots_index' => true,
            'robots_follow' => true,
            'twitter_card' => 'summary_large_image',
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Custom Override SEO Title');
        $response->assertSee('Custom override SEO meta description');
        $response->assertSee('Custom OG Title');
        $response->assertSee('Custom OG Description');
    }
}

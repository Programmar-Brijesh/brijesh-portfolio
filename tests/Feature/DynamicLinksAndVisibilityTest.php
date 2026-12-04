<?php

namespace Tests\Feature;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DynamicLinksAndVisibilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Profile::getSingleton();
    }

    public function test_dynamic_profile_links_rendered_when_present(): void
    {
        $profile = Profile::getSingleton();
        $profile->update([
            'email' => 'verified@programmerbrijesh.com',
            'phone' => '+91 98765 43210',
            'github_url' => 'https://github.com/programmerbrijesh',
            'linkedin_url' => 'https://linkedin.com/in/programmerbrijesh',
            'instagram_url' => 'https://instagram.com/programmerbrijesh',
            'youtube_url' => 'https://youtube.com/@programmerbrijesh',
            'website_url' => 'https://programmerbrijesh.com',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('mailto:verified@programmerbrijesh.com', false);
        $response->assertSee('tel:+919876543210', false);
        $response->assertSee('href="https://github.com/programmerbrijesh"', false);
        $response->assertSee('href="https://linkedin.com/in/programmerbrijesh"', false);
        $response->assertSee('href="https://instagram.com/programmerbrijesh"', false);
        $response->assertSee('href="https://youtube.com/@programmerbrijesh"', false);
        $response->assertSee('href="https://programmerbrijesh.com"', false);
    }

    public function test_missing_email_and_phone_are_completely_omitted(): void
    {
        $profile = Profile::getSingleton();
        $profile->update([
            'email' => null,
            'phone' => null,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertDontSee('mailto:', false);
        $response->assertDontSee('tel:', false);
        $response->assertDontSee('href=""', false);
        $response->assertDontSee('href="#"', false);
    }

    public function test_missing_social_urls_are_omitted(): void
    {
        $profile = Profile::getSingleton();
        $profile->update([
            'github_url' => null,
            'linkedin_url' => null,
            'instagram_url' => null,
            'youtube_url' => null,
            'website_url' => null,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertDontSee('aria-label="GitHub"', false);
        $response->assertDontSee('aria-label="LinkedIn"', false);
        $response->assertDontSee('aria-label="Instagram"', false);
        $response->assertDontSee('aria-label="YouTube"', false);
        $response->assertDontSee('aria-label="Website"', false);
        $response->assertDontSee('href="#"', false);
    }

    public function test_missing_project_urls_are_omitted(): void
    {
        Project::query()->delete();
        Project::factory()->create([
            'title' => 'Project Without External Links',
            'category' => 'Backend Development',
            'short_description' => 'A project test with null links.',
            'live_demo_url' => null,
            'github_url' => null,
            'documentation_url' => null,
            'is_published' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Project Without External Links');
        $response->assertDontSee('Live Demo');
        $response->assertDontSee('Source Code');
        $response->assertDontSee('href="#"', false);
    }

    public function test_missing_organization_and_institution_urls_are_omitted(): void
    {
        Experience::query()->delete();
        Education::query()->delete();

        Experience::factory()->create([
            'company_name' => 'Offline Enterprise Corp',
            'job_title' => 'Lead Architect',
            'company_website' => null,
            'is_published' => true,
        ]);

        Education::factory()->create([
            'institution_name' => 'State Technical Academy',
            'degree' => 'B.Tech in Computer Science',
            'institution_website' => null,
            'is_published' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Offline Enterprise Corp');
        $response->assertSee('State Technical Academy');
        $response->assertDontSee('href="#"', false);
        $response->assertDontSee('href=""', false);
    }

    public function test_correct_internal_route_generation(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee(route('contact.store'), false);
        $response->assertSee(route('admin.login'), false);
    }

    public function test_app_url_canonical_consistency(): void
    {
        $appUrl = 'https://programmerbrijesh.com';
        config(['app.url' => $appUrl]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('<link rel="canonical" href="' . $appUrl . '">', false);
        $response->assertSee('<meta property="og:url" content="' . $appUrl . '">', false);
        $response->assertSee('"url": "' . $appUrl . '"', false);

        $sitemapResponse = $this->get('/sitemap.xml');
        $sitemapResponse->assertStatus(200);
        $sitemapResponse->assertSee('<loc>' . $appUrl . '</loc>', false);

        $robotsResponse = $this->get('/robots.txt');
        $robotsResponse->assertStatus(200);
        $robotsResponse->assertSee('Sitemap: ' . $appUrl . '/sitemap.xml', false);
    }

    public function test_public_page_renders_cleanly_with_null_optional_fields(): void
    {
        $profile = Profile::getSingleton();
        $profile->update([
            'email' => null,
            'phone' => null,
            'location' => null,
            'availability_status' => null,
            'github_url' => null,
            'linkedin_url' => null,
            'instagram_url' => null,
            'youtube_url' => null,
            'website_url' => null,
            'profile_image' => null,
            'resume_path' => null,
            'skills_summary' => null,
            'terminal_bio' => null,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertDontSee('href="#"', false);
        $response->assertDontSee('href=""', false);
        $response->assertDontSee('href="null"', false);
        $response->assertDontSee('href="undefined"', false);
        $response->assertDontSee('>null<', false);
        $response->assertDontSee('>undefined<', false);
    }
}

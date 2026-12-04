<?php

namespace Tests\Feature;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PublicPortfolioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Ensure database table exists and singleton profile is seeded
        Profile::getSingleton();
    }

    protected function tearDown(): void
    {
        $brandingDir = public_path('uploads/branding');
        if (File::isDirectory($brandingDir)) {
            $files = File::files($brandingDir);
            foreach ($files as $file) {
                if (str_starts_with($file->getFilename(), 'test_brand_')) {
                    File::delete($file->getRealPath());
                }
            }
        }

        parent::tearDown();
    }

    public function test_homepage_can_be_rendered_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('PROGRAMMER BRIJESH');
        $response->assertSee('Building Scalable Digital Experiences');
        $response->assertSee('Technical Expertise');
        $response->assertSee('Selected Works');
        $response->assertSee('Developer Terminal');
    }

    public function test_homepage_displays_dynamic_profile_information(): void
    {
        $profile = Profile::getSingleton();
        $profile->update([
            'full_name' => 'Brijesh The Architect',
            'professional_title' => 'Senior Principal Systems Engineer',
            'hero_heading' => 'Architecting Resilient Distributed Clouds',
            'about_heading' => 'Engineering With First Principles',
            'availability_status' => 'Available for Consulting',
            'email' => 'contact@architectbrijesh.io',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Brijesh The Architect');
        $response->assertSee('Senior Principal Systems Engineer');
        $response->assertSee('Architecting Resilient Distributed Clouds');
        $response->assertSee('Engineering With First Principles');
        $response->assertSee('Available for Consulting');
        $response->assertSee('contact@architectbrijesh.io');
    }

    public function test_homepage_displays_published_projects_and_excludes_drafts(): void
    {
        $publishedProject = Project::factory()->create([
            'title' => 'Quantum Ledger Platform',
            'category' => 'Backend Development',
            'short_description' => 'A high throughput transactional ledger.',
            'is_published' => true,
            'is_featured' => true,
        ]);

        $draftProject = Project::factory()->create([
            'title' => 'Secret Stealth Project',
            'category' => 'Internal',
            'short_description' => 'Unreleased confidential codebase.',
            'is_published' => false,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Quantum Ledger Platform');
        $response->assertSee('A high throughput transactional ledger.');
        $response->assertDontSee('Secret Stealth Project');
        $response->assertDontSee('Unreleased confidential codebase.');
    }

    public function test_homepage_displays_published_skills_and_excludes_drafts(): void
    {
        $publishedSkill = Skill::factory()->create([
            'name' => 'Rust Systems Programming',
            'category' => 'Systems',
            'proficiency_level' => 'Advanced',
            'proficiency_percentage' => 88,
            'is_published' => true,
        ]);

        $draftSkill = Skill::factory()->create([
            'name' => 'Unpublished Experimental Skill',
            'category' => 'Experimental',
            'is_published' => false,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Rust Systems Programming');
        $response->assertSee('Systems');
        $response->assertDontSee('Unpublished Experimental Skill');
    }

    public function test_homepage_displays_published_experiences_and_excludes_drafts(): void
    {
        $publishedExp = Experience::factory()->create([
            'job_title' => 'Lead Infrastructure Engineer',
            'company_name' => 'Apex Cloud Inc',
            'employment_type' => 'Full-time',
            'work_mode' => 'Remote',
            'short_description' => 'Scaled microservice clusters globally.',
            'is_published' => true,
            'is_current' => true,
        ]);

        $draftExp = Experience::factory()->create([
            'job_title' => 'Confidential Advisor',
            'company_name' => 'Ghost Company',
            'is_published' => false,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Lead Infrastructure Engineer');
        $response->assertSee('Apex Cloud Inc');
        $response->assertSee('Scaled microservice clusters globally.');
        $response->assertDontSee('Confidential Advisor');
        $response->assertDontSee('Ghost Company');
    }

    public function test_homepage_displays_published_educations_and_excludes_drafts(): void
    {
        $publishedEdu = Education::factory()->create([
            'degree' => 'Bachelor of Technology',
            'institution_name' => 'Apex Institute of Technology',
            'field_of_study' => 'Computer Science and Engineering',
            'education_level' => "Bachelor's",
            'is_published' => true,
        ]);

        $draftEdu = Education::factory()->create([
            'degree' => 'Honorary Doctorate in Stealth',
            'institution_name' => 'Secret Academy',
            'is_published' => false,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Bachelor of Technology');
        $response->assertSee('Apex Institute of Technology');
        $response->assertSee('Computer Science and Engineering');
        $response->assertDontSee('Honorary Doctorate in Stealth');
        $response->assertDontSee('Secret Academy');
    }


    public function test_homepage_displays_education_institution_logo_when_available(): void
    {
        Education::query()->delete();

        $eduWithLogo = Education::factory()->create([
            'degree' => 'B.Tech in Artificial Intelligence',
            'institution_name' => 'IIT Bombay',
            'institution_logo_path' => 'uploads/educations/test_logo.png',
            'is_published' => true,
        ]);

        $eduWithoutLogo = Education::factory()->create([
            'degree' => 'High School Science',
            'institution_name' => 'City School',
            'institution_logo_path' => null,
            'is_published' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('uploads/educations/test_logo.png');
        $response->assertSee('education-institution-logo-wrap');
        $response->assertSee('IIT Bombay');
        $response->assertSee('City School');
    }

    public function test_homepage_displays_experience_company_logo_when_available(): void
    {
        Experience::query()->delete();

        $expWithLogo = Experience::factory()->create([
            'job_title' => 'Senior Full Stack Engineer',
            'company_name' => 'Acme Cloud Corp',
            'company_logo_path' => 'uploads/experiences/acme_logo.png',
            'is_published' => true,
        ]);

        $expWithoutLogo = Experience::factory()->create([
            'job_title' => 'Junior Web Developer',
            'company_name' => 'Legacy Systems',
            'company_logo_path' => null,
            'is_published' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('uploads/experiences/acme_logo.png');
        $response->assertSee('experience-company-logo-wrap');
        $response->assertSee('Acme Cloud Corp');
        $response->assertSee('Legacy Systems');
    }

    public function test_homepage_embeds_sanitized_terminal_data(): void
    {
        $profile = Profile::getSingleton();
        $profile->update([
            'full_name' => 'Programmer Brijesh',
            'email' => 'admin@programmerbrijesh.com',
        ]);

        Project::factory()->create([
            'title' => 'Terminal Integrated Project',
            'is_published' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('portfolio-terminal-data');
        $response->assertSee('Terminal Integrated Project');
    }

    public function test_homepage_handles_empty_records_gracefully(): void
    {
        // Tables exist but are empty
        Project::query()->delete();
        Skill::query()->delete();
        Experience::query()->delete();
        Education::query()->delete();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('PROGRAMMER BRIJESH');
        $response->assertSee('Skills catalog is currently being updated.');
        $response->assertSee('Projects showcase is being populated.');
        $response->assertSee('Career history entries are being updated.');
        $response->assertSee('Academic profile is being updated.');
    }

    public function test_public_navbar_displays_uploaded_logo(): void
    {
        $uploadDir = public_path('uploads/branding');
        if (! File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $testLogoName = 'test_brand_logo.png';
        $fullPath = $uploadDir . '/' . $testLogoName;
        file_put_contents($fullPath, 'fake-logo-data');

        $profile = Profile::getSingleton();
        $profile->update([
            'navbar_logo_path' => 'uploads/branding/' . $testLogoName,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('class="brand-logo-img"', false);
        $response->assertSee(asset('uploads/branding/' . $testLogoName));
        $response->assertDontSee('<span class="brand-monogram">PB</span>', false);

        // Clean up
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }

    public function test_public_navbar_uses_pb_fallback_when_no_logo_exists(): void
    {
        $profile = Profile::getSingleton();
        $profile->update([
            'navbar_logo_path' => null,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('<span class="brand-monogram">PB</span>', false);
        $response->assertDontSee('class="brand-logo-img"', false);
    }

    public function test_homepage_has_correct_seo_title_meta_description_and_canonical(): void
    {
        $profile = Profile::getSingleton();
        $profile->update([
            'full_name' => 'Brijesh Verma',
            'about_description' => 'Welcome to the official website of Brijesh Verma, also known as Programmer Brijesh. Explore his profile, developer journey, skills, projects and professional work.',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('<title>Brijesh Verma (@Programmer Brijesh) | Official Portfolio</title>', false);
        $response->assertSee('name="description" content="Welcome to the official website of Brijesh Verma, also known as Programmer Brijesh. Explore his profile, developer journey, skills, projects and professional work."', false);
        $response->assertSee('name="author" content="Brijesh Verma (Programmer Brijesh)"', false);
        $response->assertSee('<link rel="canonical" href="' . rtrim(config('app.url'), '/') . '">', false);
        $response->assertSee('name="robots" content="index, follow', false);

        // Open Graph & Twitter Cards
        $response->assertSee('property="og:title" content="Brijesh Verma (@Programmer Brijesh) | Official Portfolio"', false);
        $response->assertSee('property="og:type" content="profile"', false);
        $response->assertSee('property="profile:first_name" content="Brijesh"', false);
        $response->assertSee('property="profile:last_name" content="Verma"', false);
        $response->assertSee('property="profile:username" content="Programmer Brijesh"', false);
        $response->assertSee('name="twitter:card" content="summary_large_image"', false);
        $response->assertSee('name="twitter:title" content="Brijesh Verma (@Programmer Brijesh) | Official Portfolio"', false);
    }

    public function test_seo_uses_actual_database_profile_information(): void
    {
        $profile = Profile::getSingleton();
        $profile->update([
            'full_name' => 'Dev Tester',
            'professional_title' => 'Cloud Solutions Architect',
            'about_description' => 'Custom dynamic description for SEO testing.',
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('<title>Dev Tester (@Programmer Brijesh) | Official Portfolio</title>', false);
        $response->assertSee('name="description" content="Custom dynamic description for SEO testing."', false);

        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $response->getContent(), $matches);
        $schema = json_decode($matches[1], true);
        $graph = collect($schema['@graph'])->keyBy('@type');
        $person = $graph->get('Person');

        $this->assertEquals('Dev Tester', $person['name']);
        $this->assertEquals('Cloud Solutions Architect', $person['jobTitle']);
        $this->assertEquals('Custom dynamic description for SEO testing.', $person['description']);
    }

    public function test_missing_email_is_handled_correctly(): void
    {
        $profile = Profile::getSingleton();
        $profile->update([
            'email' => null,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);

        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $response->getContent(), $matches);
        $schema = json_decode($matches[1], true);
        $graph = collect($schema['@graph'])->keyBy('@type');
        $person = $graph->get('Person');

        $this->assertArrayNotHasKey('email', $person);
        $response->assertDontSee('mailto:admin@programmerbrijesh.com');
    }

    public function test_missing_location_does_not_generate_fake_address_data(): void
    {
        $profile = Profile::getSingleton();
        $profile->update([
            'location' => null,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);

        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $response->getContent(), $matches);
        $schema = json_decode($matches[1], true);
        $graph = collect($schema['@graph'])->keyBy('@type');
        $person = $graph->get('Person');

        $this->assertArrayNotHasKey('address', $person);
    }

    public function test_missing_profile_image_does_not_generate_broken_url(): void
    {
        $profile = Profile::getSingleton();
        $profile->update([
            'profile_image_path' => null,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);

        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $response->getContent(), $matches);
        $schema = json_decode($matches[1], true);
        $graph = collect($schema['@graph'])->keyBy('@type');
        $person = $graph->get('Person');

        $this->assertArrayNotHasKey('image', $person);
        $response->assertDontSee('property="og:image"', false);
        $response->assertDontSee('name="twitter:image"', false);
    }

    public function test_missing_social_urls_do_not_appear_in_same_as(): void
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

        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $response->getContent(), $matches);
        $schema = json_decode($matches[1], true);
        $graph = collect($schema['@graph'])->keyBy('@type');
        $person = $graph->get('Person');

        $this->assertTrue(! isset($person['sameAs']) || empty($person['sameAs']));
    }

    public function test_canonical_uses_configured_app_url(): void
    {
        config(['app.url' => 'https://custom-brand-domain.org']);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('<link rel="canonical" href="https://custom-brand-domain.org">', false);
        $response->assertSee('property="og:url" content="https://custom-brand-domain.org"', false);

        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $response->getContent(), $matches);
        $schema = json_decode($matches[1], true);
        $graph = collect($schema['@graph'])->keyBy('@type');
        $person = $graph->get('Person');
        $this->assertEquals('https://custom-brand-domain.org#person', $person['@id']);
    }

    public function test_json_ld_remains_valid_when_optional_values_are_null(): void
    {
        $profile = Profile::getSingleton();
        $profile->update([
            'email' => null,
            'phone' => null,
            'location' => null,
            'professional_title' => null,
            'about_description' => null,
            'profile_image_path' => null,
            'github_url' => null,
            'linkedin_url' => null,
            'instagram_url' => null,
            'youtube_url' => null,
            'website_url' => null,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);

        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $response->getContent(), $matches);
        $this->assertNotEmpty($matches[1]);

        $schema = json_decode($matches[1], true);
        $this->assertIsArray($schema);
        $this->assertEquals(JSON_ERROR_NONE, json_last_error());
        $this->assertEquals('https://schema.org', $schema['@context']);
        $this->assertArrayHasKey('@graph', $schema);
    }

    public function test_sitemap_uses_configured_app_url(): void
    {
        config(['app.url' => 'https://production-deployment.com']);

        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $response->assertSee('<loc>https://production-deployment.com</loc>', false);
    }

    public function test_robots_txt_references_the_configured_sitemap_url(): void
    {
        config(['app.url' => 'https://production-deployment.com']);

        $response = $this->get('/robots.txt');
        $response->assertStatus(200);
        $response->assertSee('Sitemap: https://production-deployment.com/sitemap.xml');
    }

    public function test_updating_profile_settings_changes_the_rendered_seo_output(): void
    {
        $admin = \App\Models\User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->put(route('admin.profile.update'), [
            'full_name' => 'Brijesh The Engineer',
            'professional_title' => 'Principal Software Engineer',
            'about_description' => 'Updated about description via admin panel.',
            'hero_heading' => 'Building Scalable Digital Experiences',
            'hero_intro' => 'Hi, I am Brijesh',
            'about_heading' => 'About Architecture',
            'availability_status' => 'Available for Consulting',
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('<title>Brijesh The Engineer (@Programmer Brijesh) | Official Portfolio</title>', false);
        $response->assertSee('name="description" content="Updated about description via admin panel."', false);
    }

    public function test_no_placeholder_domain_or_example_email_appears_in_production_html(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertDontSee('your-domain.com');
        $response->assertDontSee('example.com');
        $response->assertDontSee('broken.jpg');
    }

    public function test_homepage_renders_valid_connected_personal_entity_json_ld_schema(): void
    {
        $profile = Profile::getSingleton();
        $profile->update([
            'github_url' => 'https://github.com/programmer-brijesh',
            'linkedin_url' => 'https://linkedin.com/in/programmer-brijesh',
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);

        // Extract JSON-LD script content
        $content = $response->getContent();
        $this->assertMatchesRegularExpression('/<script type="application\/ld\+json">(.*?)<\/script>/s', $content);

        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $content, $matches);
        $this->assertNotEmpty($matches[1]);

        $schema = json_decode($matches[1], true);
        $this->assertIsArray($schema);
        $this->assertEquals('https://schema.org', $schema['@context']);
        $this->assertArrayHasKey('@graph', $schema);

        $graph = collect($schema['@graph'])->keyBy('@type');

        $canonical = rtrim(config('app.url'), '/');

        // 1. Person Entity
        $this->assertTrue($graph->has('Person'));
        $person = $graph->get('Person');
        $this->assertEquals('Brijesh Verma', $person['name']);
        $this->assertEquals(['Brijesh', 'Programmer Brijesh'], $person['alternateName']);
        $this->assertEquals($canonical, $person['url']);
        $this->assertEquals('Full Stack Developer', $person['jobTitle']);
        $this->assertContains('https://github.com/programmer-brijesh', $person['sameAs']);
        $this->assertContains('https://linkedin.com/in/programmer-brijesh', $person['sameAs']);

        // 2. WebSite Entity connected to Person
        $this->assertTrue($graph->has('WebSite'));
        $website = $graph->get('WebSite');
        $this->assertEquals('Programmer Brijesh', $website['name']);
        $this->assertEquals($canonical . '#person', $website['publisher']['@id']);

        // 3. ProfilePage Entity connected to WebSite and Person
        $this->assertTrue($graph->has('ProfilePage'));
        $profilePage = $graph->get('ProfilePage');
        $this->assertEquals('Brijesh Verma (@Programmer Brijesh) | Official Portfolio', $profilePage['name']);
        $this->assertEquals($canonical . '#website', $profilePage['isPartOf']['@id']);
        $this->assertEquals($canonical . '#person', $profilePage['about']['@id']);
        $this->assertEquals($canonical . '#person', $profilePage['mainEntity']['@id']);
    }

    public function test_homepage_content_prominently_features_personal_identity(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Brijesh Verma');
        $response->assertSee('Who is Brijesh Verma?');
        $response->assertSee('PROGRAMMER BRIJESH');
        $response->assertSee('Full Stack Developer');
        $response->assertSee('Technical Expertise');
        $response->assertSee('Selected Projects');
        $response->assertSee('Professional Journey');
        $response->assertSee('Education & Qualifications');
    }

    public function test_sitemap_xml_returns_valid_xml_and_excludes_admin(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/xml; charset=utf-8');
        $response->assertSee('<urlset', false);
        $response->assertSee('<loc>' . url('/') . '</loc>', false);
        $response->assertSee('<changefreq>weekly</changefreq>', false);
        $response->assertSee('<priority>1.0</priority>', false);

        // Strict exclusion
        $response->assertDontSee('/admin');
        $response->assertDontSee('/login');
    }

    public function test_robots_txt_disallows_admin_and_references_sitemap(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200);
        $response->assertSee('User-agent: *');
        $response->assertSee('Allow: /');
        $response->assertSee('Disallow: /admin');
        $response->assertSee('Disallow: /admin/');
        $response->assertSee('Disallow: /login');
        $response->assertSee('Sitemap: ' . url('/sitemap.xml'));
    }

    public function test_admin_pages_contain_noindex_nofollow_tags_and_headers(): void
    {
        // 1. Guest admin login page
        $loginResponse = $this->get('/admin/login');
        $loginResponse->assertStatus(200);
        $loginResponse->assertSee('name="robots" content="noindex, nofollow, noarchive"', false);
        $loginResponse->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');

        // 2. Protected admin dashboard
        $admin = \App\Models\User::factory()->create(['is_admin' => true]);
        $dashResponse = $this->actingAs($admin)->get('/admin/dashboard');
        $dashResponse->assertStatus(200);
        $dashResponse->assertSee('name="robots" content="noindex, nofollow, noarchive"', false);
        $dashResponse->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');
    }
}


<?php

namespace Tests\Feature;

use App\Models\Experience;
use App\Models\Project;
use App\Models\SeoSetting;
use App\Models\User;
use App\Support\TagParser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CommaSeparatedTagRenderingTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::factory()->create([
            'email' => 'admin@programmerbrijesh.com',
            'is_admin' => true,
        ]);
    }

    /**
     * 1. Test TagParser normalization unit logic directly.
     */
    public function test_tag_parser_splits_trims_cleans_and_deduplicates(): void
    {
        $input = 'PHP 8, Laravel, MySQL, JavaScript, AJAX, HTML5, CSS3, Bootstrap';
        $expected = [
            'PHP 8',
            'Laravel',
            'MySQL',
            'JavaScript',
            'AJAX',
            'HTML5',
            'CSS3',
            'Bootstrap',
        ];

        $this->assertSame($expected, TagParser::parse($input));

        // Test with extra whitespaces and empty values
        $messy = '  PHP 8 , , Laravel , ,  mysql ,  LARAVEL  , CSS3 ';
        $this->assertSame(['PHP 8', 'Laravel', 'mysql', 'CSS3'], TagParser::parse($messy));

        // Test with array input where elements contain commas
        $arrayWithCommas = ['PHP 8, Laravel', 'MySQL, JavaScript', 'HTML5'];
        $this->assertSame(['PHP 8', 'Laravel', 'MySQL', 'JavaScript', 'HTML5'], TagParser::parse($arrayWithCommas));

        // Test with JSON encoded string
        $jsonInput = json_encode(['PHP 8, Laravel, MySQL', 'Bootstrap']);
        $this->assertSame(['PHP 8', 'Laravel', 'MySQL', 'Bootstrap'], TagParser::parse($jsonInput));

        // Test with null or empty
        $this->assertSame([], TagParser::parse(null));
        $this->assertSame([], TagParser::parse(''));
        $this->assertSame([], TagParser::parse([]));
    }

    /**
     * 2. Test Project model handles legacy comma-separated DB values.
     */
    public function test_project_model_normalizes_legacy_stored_comma_separated_technologies(): void
    {
        // Directly insert raw legacy JSON containing a comma-separated string
        $rawId = DB::table('projects')->insertGetId([
            'title' => 'Legacy Web Application',
            'slug' => 'legacy-web-app',
            'short_description' => 'A legacy project with comma-separated tags.',
            'full_description' => 'Full narrative description of the legacy project.',
            'category' => 'Web Development',
            'status' => 'completed',
            'technologies' => json_encode(['PHP 8, Laravel, MySQL, JavaScript, AJAX, HTML5, CSS3, Bootstrap']),
            'is_published' => true,
            'is_featured' => true,
            'display_order' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $project = Project::findOrFail($rawId);

        $this->assertCount(8, $project->technologies);
        $this->assertSame('PHP 8', $project->technologies[0]);
        $this->assertSame('Bootstrap', $project->technologies[7]);
    }

    /**
     * 3. Test Experience model handles legacy comma-separated DB values.
     */
    public function test_experience_model_normalizes_legacy_stored_comma_separated_technologies(): void
    {
        $rawId = DB::table('experiences')->insertGetId([
            'job_title' => 'Senior Lead Architect',
            'company_name' => 'Legacy Tech Systems',
            'employment_type' => 'Full-time',
            'work_mode' => 'Remote',
            'start_date' => '2022-01-01',
            'is_current' => true,
            'technologies' => json_encode(['PHP 8, Laravel, MySQL, JavaScript, AJAX, HTML5, CSS3, Bootstrap']),
            'is_published' => true,
            'display_order' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $experience = Experience::findOrFail($rawId);

        $this->assertCount(8, $experience->technologies);
        $this->assertSame('PHP 8', $experience->technologies[0]);
        $this->assertSame('Bootstrap', $experience->technologies[7]);
    }

    /**
     * 4. Test creating a Project via Admin Controller parses comma-separated input.
     */
    public function test_admin_can_create_project_with_comma_separated_technologies(): void
    {
        $response = $this->actingAs($this->adminUser)->post(route('admin.projects.store'), [
            'title' => 'Multi-Tag Test Platform',
            'short_description' => 'Testing automated tag splitting for projects.',
            'full_description' => 'Complete detailed breakdown of the test project.',
            'category' => 'Backend Development',
            'status' => 'completed',
            'technologies' => 'PHP 8, Laravel, MySQL, JavaScript, AJAX, HTML5, CSS3, Bootstrap',
            'is_published' => '1',
            'display_order' => 1,
        ]);

        $project = Project::where('title', 'Multi-Tag Test Platform')->firstOrFail();

        $this->assertCount(8, $project->technologies);
        $this->assertContains('PHP 8', $project->technologies);
        $this->assertContains('Laravel', $project->technologies);
        $this->assertContains('MySQL', $project->technologies);
        $this->assertContains('JavaScript', $project->technologies);
        $this->assertContains('AJAX', $project->technologies);
        $this->assertContains('HTML5', $project->technologies);
        $this->assertContains('CSS3', $project->technologies);
        $this->assertContains('Bootstrap', $project->technologies);
    }

    /**
     * 5. Test creating an Experience via Admin Controller parses comma-separated input.
     */
    public function test_admin_can_create_experience_with_comma_separated_technologies(): void
    {
        $response = $this->actingAs($this->adminUser)->post(route('admin.experiences.store'), [
            'job_title' => 'Full Stack Developer',
            'company_name' => 'Tech Innovations Ltd',
            'employment_type' => 'Full-time',
            'work_mode' => 'Hybrid',
            'start_date' => '2023-01-01',
            'is_current' => '1',
            'technologies' => 'PHP 8, Laravel, MySQL, JavaScript, AJAX, HTML5, CSS3, Bootstrap',
            'is_published' => '1',
            'display_order' => 1,
        ]);

        $experience = Experience::where('company_name', 'Tech Innovations Ltd')->firstOrFail();

        $this->assertCount(8, $experience->technologies);
        $this->assertContains('PHP 8', $experience->technologies);
        $this->assertContains('Laravel', $experience->technologies);
        $this->assertContains('Bootstrap', $experience->technologies);
    }

    /**
     * 6. Test public portfolio renders independent chips/tags.
     */
    public function test_public_portfolio_renders_individual_technology_chips(): void
    {
        Project::factory()->create([
            'title' => 'E-Commerce Ecosystem',
            'technologies' => 'PHP 8, Laravel, MySQL, JavaScript, AJAX, HTML5, CSS3, Bootstrap',
            'is_published' => true,
        ]);

        Experience::factory()->create([
            'job_title' => 'Staff Software Engineer',
            'company_name' => 'Enterprise Cloud Systems',
            'technologies' => 'PHP 8, Laravel, MySQL, JavaScript, AJAX, HTML5, CSS3, Bootstrap',
            'is_published' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);

        // Verify chips are rendered as separate HTML entities rather than one combined string
        $response->assertDontSee('>PHP 8, Laravel, MySQL, JavaScript, AJAX, HTML5, CSS3, Bootstrap<', false);
        $response->assertSee('PHP 8');
        $response->assertSee('Laravel');
        $response->assertSee('MySQL');
    }

    /**
     * 7. Test editing existing Project loads individual tags into form view.
     */
    public function test_project_edit_view_loads_individual_tags_in_serialized_input(): void
    {
        $project = Project::factory()->create([
            'technologies' => 'PHP 8, Laravel, MySQL',
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('admin.projects.edit', $project));

        $response->assertStatus(200);
        $response->assertSee('&quot;PHP 8&quot;,&quot;Laravel&quot;,&quot;MySQL&quot;', false);
    }

    /**
     * 8. Test SeoSetting secondary_keywords handles comma separation cleanly.
     */
    public function test_seo_secondary_keywords_normalizes_comma_separated_strings(): void
    {
        $seo = SeoSetting::firstOrCreate(['is_singleton' => true], [
            'page_title' => 'Brijesh Verma Portfolio',
        ]);

        $this->actingAs($this->adminUser)->put(route('admin.seo.update'), [
            'page_title' => 'Brijesh Verma — Senior Engineer',
            'secondary_keywords' => 'Programmer Brijesh, Full Stack Developer, Laravel Developer, Programmer Brijesh',
        ]);

        $seo->refresh();
        $this->assertSame(['Programmer Brijesh', 'Full Stack Developer', 'Laravel Developer'], $seo->secondary_keywords);
    }
}


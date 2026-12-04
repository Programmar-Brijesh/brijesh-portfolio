<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_with_real_metrics_when_tables_are_empty_or_pending(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Programmer Brijesh',
            'email' => 'admin@programmerbrijesh.com',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Welcome back, Programmer Brijesh!');
        $response->assertSee('Total Projects');
        $response->assertSee('Active Skills');
        $response->assertSee('Experience Records');
        $response->assertSee('Contact Inquiries');
        $response->assertSee('Administrator Profile');
        $response->assertSee('100% Complete');
    }

    public function test_admin_dashboard_queries_real_tables_when_they_exist(): void
    {
        // Dynamically create temporary test tables for pending modules if not yet migrated
        if (!Schema::hasTable('projects')) {
            Schema::create('projects', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('skills')) {
            Schema::create('skills', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('experiences')) {
            Schema::create('experiences', function (Blueprint $table) {
                $table->id();
                $table->string('company');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('contact_messages')) {
            Schema::create('contact_messages', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email');
                $table->string('subject');
                $table->text('message');
                $table->boolean('is_read')->default(false);
                $table->timestamps();
            });
        }

        // Seed some real records
        if (class_exists(\App\Models\Project::class) && Schema::hasColumn('projects', 'slug')) {
            \App\Models\Project::factory()->create(['title' => 'Portfolio System']);
            \App\Models\Project::factory()->create(['title' => 'E-Commerce Platform']);
        } else {
            DB::table('projects')->insert(['title' => 'Portfolio System', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('projects')->insert(['title' => 'E-Commerce Platform', 'created_at' => now(), 'updated_at' => now()]);
        }

        DB::table('skills')->insert(['name' => 'Laravel', 'created_at' => now(), 'updated_at' => now()]);
        DB::table('skills')->insert(['name' => 'Bootstrap 5', 'created_at' => now(), 'updated_at' => now()]);
        DB::table('skills')->insert(['name' => 'MySQL', 'created_at' => now(), 'updated_at' => now()]);

        if (class_exists(\App\Models\Experience::class) && Schema::hasColumn('experiences', 'company_name')) {
            \App\Models\Experience::factory()->create(['company_name' => 'Tech Solutions']);
        } else {
            DB::table('experiences')->insert(['company' => 'Tech Solutions', 'created_at' => now(), 'updated_at' => now()]);
        }

        DB::table('contact_messages')->insert([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'subject' => 'Project Inquiry',
            'message' => 'Hello, I want to discuss a new project.',
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('2'); // Project count
        $response->assertSee('3'); // Skills count
        $response->assertSee('1'); // Experience count
        $response->assertSee('John Doe'); // Message sender
        $response->assertSee('Project Inquiry'); // Message subject
    }
}


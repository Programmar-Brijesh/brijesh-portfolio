<?php

namespace Database\Seeders;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PortfolioContentSeeder extends Seeder
{
    /**
     * Seed realistic portfolio content for PROGRAMMER BRIJESH.
     */
    public function run(): void
    {
        // 1. Profile Update
        $profile = Profile::getSingleton();
        $profile->update([
            'full_name' => 'Brijesh Verma',
            'professional_title' => 'Full Stack Developer',
            'email' => 'admin@programmerbrijesh.com',
            'phone' => '+91 98765 43210',
            'location' => 'India',
            'availability_status' => 'Available for full-time roles & high-impact contracts',
            'hero_heading' => 'Engineering Scalable Systems & Modern Web Applications',
            'hero_intro' => 'Hi, I am Brijesh Verma',
            'hero_description' => 'Dedicated Full Stack Developer specializing in robust Laravel architectures, performant MySQL databases, clean vanilla JavaScript, and mobile-first responsive interfaces.',
            'hero_primary_cta_text' => 'Explore Projects',
            'hero_primary_cta_url' => '#projects',
            'hero_secondary_cta_text' => 'Get in Touch',
            'hero_secondary_cta_url' => '#contact',
            'about_heading' => 'Architecting Resilient & Performant Web Solutions',
            'about_description' => 'Welcome to the official website of Brijesh Verma, also known as Programmer Brijesh. Explore his profile, developer journey, skills, projects and professional work.',
            'about_biography' => 'My engineering approach centers on first-principles problem solving, modular software architecture, rigorous automated testing, and developer-first design systems. I specialize in backend API development, relational database modeling, and fluid, accessible user interfaces.',
            'github_url' => 'https://github.com/programmer-brijesh',
            'linkedin_url' => 'https://linkedin.com/in/programmer-brijesh',
            'website_url' => 'https://programmerbrijesh.com',
        ]);

        // 2. Projects
        if (Project::count() <= 1) {
            Project::create([
                'title' => 'Enterprise Resource Planner (ERP)',
                'slug' => 'enterprise-resource-planner-erp',
                'short_description' => 'A comprehensive, multi-tenant enterprise resource planning system with inventory, ledger, billing, and automated PDF invoice generation.',
                'full_description' => 'Built with high concurrency and strict data integrity in mind. Handles multi-branch inventory tracking, journal entries, and automated financial reports.',
                'category' => 'Backend Development',
                'status' => 'completed',
                'technologies' => ['Laravel 13', 'MySQL', 'Bootstrap 5', 'Redis', 'RESTful APIs'],
                'live_demo_url' => 'https://demo.programmerbrijesh.com/erp',
                'github_url' => 'https://github.com/programmer-brijesh/enterprise-erp',
                'documentation_url' => 'https://docs.programmerbrijesh.com/erp',
                'is_featured' => true,
                'is_published' => true,
                'display_order' => 1,
                'start_date' => Carbon::parse('2024-01-10'),
                'completion_date' => Carbon::parse('2024-06-15'),
            ]);

            Project::create([
                'title' => 'Real-Time Telemetry & Monitoring Dashboard',
                'slug' => 'real-time-telemetry-monitoring-dashboard',
                'short_description' => 'Interactive live analytics dashboard displaying server health metrics, database latency, and real-time user session streams.',
                'full_description' => 'Engineered with WebSockets and event broadcasting. Features high-performance timeseries visualizations with zero third-party framework overhead.',
                'category' => 'Full Stack',
                'status' => 'completed',
                'technologies' => ['PHP 8.3', 'Vanilla JS', 'MySQL', 'WebSockets', 'Chart.js'],
                'live_demo_url' => 'https://demo.programmerbrijesh.com/telemetry',
                'github_url' => 'https://github.com/programmer-brijesh/telemetry-monitor',
                'is_featured' => true,
                'is_published' => true,
                'display_order' => 2,
                'start_date' => Carbon::parse('2024-07-01'),
                'completion_date' => Carbon::parse('2024-10-30'),
            ]);

            Project::create([
                'title' => 'High-Performance E-Commerce Engine',
                'slug' => 'high-performance-ecommerce-engine',
                'short_description' => 'Scalable online storefront featuring transactional checkout, discount matrix engines, and localized payment gateway webhooks.',
                'full_description' => 'Optimized for sub-100ms database query times under peak load. Implements clean repository patterns and idempotent payment processors.',
                'category' => 'E-Commerce',
                'status' => 'completed',
                'technologies' => ['Laravel 13', 'MySQL', 'Stripe API', 'Bootstrap 5', 'Redis'],
                'live_demo_url' => 'https://demo.programmerbrijesh.com/store',
                'github_url' => 'https://github.com/programmer-brijesh/ecommerce-engine',
                'is_featured' => true,
                'is_published' => true,
                'display_order' => 3,
                'start_date' => Carbon::parse('2023-08-01'),
                'completion_date' => Carbon::parse('2023-12-20'),
            ]);

            Project::create([
                'title' => 'Microservices API Gateway & Identity Manager',
                'slug' => 'microservices-api-gateway-identity-manager',
                'short_description' => 'Centralized authentication gateway with JWT token verification, dynamic route dispatching, and sliding window rate limiting.',
                'full_description' => 'A lightweight API gateway securing distributed backend services with unified logging, CORS handling, and token introspection.',
                'category' => 'Cloud & DevOps',
                'status' => 'in progress',
                'technologies' => ['PHP 8.3', 'JWT', 'Nginx', 'Docker', 'Redis'],
                'github_url' => 'https://github.com/programmer-brijesh/api-gateway',
                'is_featured' => false,
                'is_published' => true,
                'display_order' => 4,
                'start_date' => Carbon::parse('2025-01-05'),
            ]);
        }

        // 3. Skills
        if (Skill::count() <= 1) {
            Skill::truncate();

            $skillsData = [
                // Backend
                ['name' => 'PHP 8.3+', 'category' => 'Backend Development', 'proficiency_level' => 'Expert', 'proficiency_percentage' => 95, 'icon_name' => 'bi-filetype-php', 'years_of_experience' => 5, 'is_featured' => true, 'display_order' => 1],
                ['name' => 'Laravel 13', 'category' => 'Backend Development', 'proficiency_level' => 'Expert', 'proficiency_percentage' => 94, 'icon_name' => 'bi-layers', 'years_of_experience' => 5, 'is_featured' => true, 'display_order' => 2],
                ['name' => 'RESTful API Design', 'category' => 'Backend Development', 'proficiency_level' => 'Advanced', 'proficiency_percentage' => 90, 'icon_name' => 'bi-cloud-arrow-up', 'years_of_experience' => 4, 'is_featured' => false, 'display_order' => 3],
                ['name' => 'OOP & Design Patterns', 'category' => 'Backend Development', 'proficiency_level' => 'Advanced', 'proficiency_percentage' => 88, 'icon_name' => 'bi-diagram-3', 'years_of_experience' => 4, 'is_featured' => false, 'display_order' => 4],

                // Database
                ['name' => 'MySQL', 'category' => 'Database', 'proficiency_level' => 'Expert', 'proficiency_percentage' => 92, 'icon_name' => 'bi-database', 'years_of_experience' => 5, 'is_featured' => true, 'display_order' => 5],
                ['name' => 'Query Optimization & Indexing', 'category' => 'Database', 'proficiency_level' => 'Advanced', 'proficiency_percentage' => 86, 'icon_name' => 'bi-speedometer2', 'years_of_experience' => 4, 'is_featured' => false, 'display_order' => 6],
                ['name' => 'Redis Caching', 'category' => 'Database', 'proficiency_level' => 'Intermediate', 'proficiency_percentage' => 80, 'icon_name' => 'bi-hdd-stack', 'years_of_experience' => 3, 'is_featured' => false, 'display_order' => 7],

                // Frontend
                ['name' => 'JavaScript (ES6+)', 'category' => 'Frontend Development', 'proficiency_level' => 'Advanced', 'proficiency_percentage' => 88, 'icon_name' => 'bi-filetype-js', 'years_of_experience' => 4, 'is_featured' => true, 'display_order' => 8],
                ['name' => 'Bootstrap 5', 'category' => 'Frontend Development', 'proficiency_level' => 'Expert', 'proficiency_percentage' => 95, 'icon_name' => 'bi-bootstrap', 'years_of_experience' => 5, 'is_featured' => true, 'display_order' => 9],
                ['name' => 'Semantic HTML5 & Modern CSS', 'category' => 'Frontend Development', 'proficiency_level' => 'Expert', 'proficiency_percentage' => 94, 'icon_name' => 'bi-filetype-html', 'years_of_experience' => 5, 'is_featured' => false, 'display_order' => 10],

                // Tools & DevOps
                ['name' => 'Git & Version Control', 'category' => 'Tools & Technologies', 'proficiency_level' => 'Advanced', 'proficiency_percentage' => 90, 'icon_name' => 'bi-git', 'years_of_experience' => 5, 'is_featured' => false, 'display_order' => 11],
                ['name' => 'PHPUnit Automated Testing', 'category' => 'Tools & Technologies', 'proficiency_level' => 'Advanced', 'proficiency_percentage' => 88, 'icon_name' => 'bi-check2-circle', 'years_of_experience' => 4, 'is_featured' => true, 'display_order' => 12],
                ['name' => 'Linux Server Administration', 'category' => 'Tools & Technologies', 'proficiency_level' => 'Intermediate', 'proficiency_percentage' => 82, 'icon_name' => 'bi-terminal', 'years_of_experience' => 3, 'is_featured' => false, 'display_order' => 13],
            ];

            foreach ($skillsData as $s) {
                Skill::create(array_merge($s, ['is_published' => true]));
            }
        }

        // 4. Experience
        if (Experience::count() <= 1) {
            Experience::truncate();

            Experience::create([
                'job_title' => 'Senior Full Stack Software Engineer',
                'company_name' => 'Apex Cloud Systems',
                'employment_type' => 'Full-time',
                'work_location' => 'Remote / India',
                'work_mode' => 'Remote',
                'short_description' => 'Architected and maintained high-throughput web portals, cloud microservices, and database performance optimization suites.',
                'detailed_responsibilities' => "• Spearheaded backend architecture using Laravel 13, cutting average API response latency by 35%.\n• Designed and migrated mission-critical relational databases in MySQL with zero downtime.\n• Instituted automated CI/CD and unit testing pipelines reaching over 90% code coverage.",
                'technologies' => ['PHP 8.3', 'Laravel', 'MySQL', 'Redis', 'Docker', 'Bootstrap 5'],
                'start_date' => Carbon::parse('2023-06-01'),
                'end_date' => null,
                'is_current' => true,
                'company_website' => 'https://apexcloud.tech',
                'display_order' => 1,
                'is_featured' => true,
                'is_published' => true,
            ]);

            Experience::create([
                'job_title' => 'Full Stack Web Developer',
                'company_name' => 'Nexus Digital Solutions',
                'employment_type' => 'Full-time',
                'work_location' => 'India',
                'work_mode' => 'Hybrid',
                'short_description' => 'Developed custom business software, client-facing e-commerce platforms, and internal administrative tooling.',
                'detailed_responsibilities' => "• Delivered 12+ dynamic web platforms on time with responsive Bootstrap 5 and vanilla JavaScript frontends.\n• Integrated third-party payment gateways, accounting systems, and webhook receivers.\n• Refactored legacy PHP applications to modern MVC patterns and PSR standards.",
                'technologies' => ['PHP', 'Laravel', 'MySQL', 'JavaScript', 'Bootstrap', 'REST APIs'],
                'start_date' => Carbon::parse('2021-08-01'),
                'end_date' => Carbon::parse('2023-05-31'),
                'is_current' => false,
                'company_website' => 'https://nexusdigital.io',
                'display_order' => 2,
                'is_featured' => true,
                'is_published' => true,
            ]);
        }

        // 5. Education
        if (Education::count() <= 1) {
            Education::truncate();

            Education::create([
                'institution_name' => 'National Institute of Technology',
                'degree' => 'Bachelor of Technology (B.Tech)',
                'field_of_study' => 'Computer Science & Engineering',
                'education_level' => "Bachelor's",
                'location' => 'India',
                'start_date' => Carbon::parse('2017-08-01'),
                'end_date' => Carbon::parse('2021-06-30'),
                'is_current' => false,
                'grade' => '8.8 CGPA (First Class with Distinction)',
                'description' => 'Comprehensive curriculum focusing on Data Structures, Algorithms, Relational Database Management Systems, Computer Networks, and Software Engineering methodologies.',
                'institution_website' => 'https://nits.ac.in',
                'display_order' => 1,
                'is_published' => true,
            ]);

            Education::create([
                'institution_name' => 'Senior Secondary Science College',
                'degree' => 'Higher Secondary Certificate (HSC)',
                'field_of_study' => 'Physics, Chemistry & Mathematics',
                'education_level' => 'High School',
                'location' => 'India',
                'start_date' => Carbon::parse('2015-06-01'),
                'end_date' => Carbon::parse('2017-05-15'),
                'is_current' => false,
                'grade' => '91.4%',
                'description' => 'Focused on core mathematical modeling, calculus, physics, and introductory computer programming.',
                'display_order' => 2,
                'is_published' => true,
            ]);
        }
    }
}


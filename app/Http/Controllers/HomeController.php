<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\EducationService;
use App\Services\ExperienceService;
use App\Services\ProfileService;
use App\Services\ProjectService;
use App\Services\SeoSettingService;
use App\Services\SkillService;
use App\Services\WebsiteSettingService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Render the public portfolio homepage for PROGRAMMER BRIJESH.
     * All data is retrieved dynamically from database services with draft filtering.
     */
    public function index(
        ProfileService $profileService,
        ProjectService $projectService,
        SkillService $skillService,
        ExperienceService $experienceService,
        EducationService $educationService,
        SeoSettingService $seoService,
        WebsiteSettingService $websiteSettingService
    ): View {
        // 1. Singleton Profile, SEO, & Website Settings
        $profile = $profileService->getProfile();
        $seo = $seoService->getSettings();
        $websiteSetting = $websiteSettingService->getSettings();

        // 2. Published Projects (featured projects ordered first, then by display order)
        $projects = Project::query()
            ->published()
            ->orderByDesc('is_featured')
            ->ordered()
            ->get();

        $featuredProjects = $projectService->getFeaturedProjects(6);

        // 3. Published Skills (categorized and featured)
        $skillsGrouped = $skillService->getGroupedPublishedSkills();
        $featuredSkills = $skillService->getFeaturedSkills(10);
        $allSkills = $skillService->getPublishedSkills();

        // 4. Professional Experiences (published, ordered)
        $experiences = $experienceService->getPublishedExperiences();

        // 5. Educational History (published, ordered)
        $educations = $educationService->getPublishedEducations();

        // 6. Structured Client-Side Terminal Payload (safe sanitized JSON)
        $terminalData = [
            'name' => $profile->full_name,
            'title' => $profile->professional_title,
            'location' => $profile->location,
            'availability' => $profile->availability_status,
            'email' => $profile->email,
            'phone' => $profile->phone,
            'bio' => $profile->about_biography ?: $profile->about_description,
            'about' => [
                'heading' => $profile->about_heading,
                'description' => $profile->about_description,
                'biography' => $profile->about_biography,
            ],
            'socials' => array_filter([
                'github' => $profile->github_url,
                'linkedin' => $profile->linkedin_url,
                'instagram' => $profile->instagram_url,
                'youtube' => $profile->youtube_url,
                'website' => $profile->website_url,
            ]),
            'skills' => $allSkills->map(function ($s) {
                return [
                    'name' => $s->name,
                    'category' => $s->category,
                    'level' => $s->proficiency_level,
                    'percentage' => $s->proficiency_percentage,
                ];
            })->values()->all(),
            'projects' => $projects->map(function ($p) {
                return [
                    'title' => $p->title,
                    'category' => $p->category,
                    'status' => $p->status,
                    'description' => $p->short_description,
                    'technologies' => $p->technologies ?? [],
                    'demo' => $p->live_demo_url,
                    'github' => $p->github_url,
                ];
            })->values()->all(),
            'experience' => $experiences->map(function ($e) {
                return [
                    'title' => $e->job_title,
                    'company' => $e->company_name,
                    'type' => $e->employment_type,
                    'mode' => $e->work_mode,
                    'period' => $e->start_date ? $e->start_date->format('M Y') . ' - ' . ($e->is_current ? 'Present' : ($e->end_date ? $e->end_date->format('M Y') : '')) : '',
                    'is_current' => (bool) $e->is_current,
                    'technologies' => $e->technologies ?? [],
                ];
            })->values()->all(),
            'education' => $educations->map(function ($ed) {
                return [
                    'degree' => $ed->degree,
                    'institution' => $ed->institution_name,
                    'field' => $ed->field_of_study,
                    'level' => $ed->education_level,
                    'grade' => $ed->grade,
                    'period' => $ed->start_date ? $ed->start_date->format('Y') . ' - ' . ($ed->is_current ? 'Present' : ($ed->end_date ? $ed->end_date->format('Y') : '')) : '',
                ];
            })->values()->all(),
        ];

        return view('public.index', compact(
            'profile',
            'seo',
            'websiteSetting',
            'projects',
            'featuredProjects',
            'skillsGrouped',
            'featuredSkills',
            'allSkills',
            'experiences',
            'educations',
            'terminalData'
        ));
    }
}


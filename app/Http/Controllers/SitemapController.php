<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Services\SeoSettingService;
use Carbon\Carbon;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate the XML sitemap for the public portfolio.
     * Excludes admin pages and unpublished content.
     */
    public function index(SeoSettingService $seoService): Response
    {
        $seo = $seoService->getSettings();
        $profile = Profile::getSingleton();

        // Calculate latest modification date across published portfolio assets
        $dates = collect([
            $seo->updated_at,
            $profile->updated_at,
            Project::published()->max('updated_at'),
            Experience::published()->max('updated_at'),
            Education::published()->max('updated_at'),
        ])->filter();

        $lastMod = $dates->isNotEmpty()
            ? Carbon::parse($dates->max())->toAtomString()
            : Carbon::now()->toAtomString();

        $baseUrl = rtrim(config('app.url') ?: url('/'), '/');
        $homepageUrl = $baseUrl;
        $isIndexable = (bool) $seo->robots_index;

        $xml = view('seo.sitemap', compact('homepageUrl', 'lastMod', 'isIndexable'))->render();

        return response($xml, 200)
            ->header('Content-Type', 'text/xml; charset=utf-8');
    }

    /**
     * Generate robots.txt dynamically with canonical sitemap URL and indexing settings.
     */
    public function robots(SeoSettingService $seoService): Response
    {
        $seo = $seoService->getSettings();
        $content = $seoService->generateRobotsContent($seo);

        return response($content, 200)
            ->header('Content-Type', 'text/plain; charset=utf-8');
    }
}


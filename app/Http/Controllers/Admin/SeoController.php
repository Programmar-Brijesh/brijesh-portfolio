<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SeoUpdateRequest;
use App\Services\ProfileService;
use App\Services\SeoSettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SeoController extends Controller
{
    /**
     * Display the SEO management interface.
     */
    public function edit(SeoSettingService $seoService, ProfileService $profileService): View
    {
        $seo = $seoService->getSettings();
        $profile = $profileService->getProfile();

        $checklist = $seoService->getHealthChecklist($seo, $profile);
        $counts = $seoService->getPublishedCounts();
        $jsonLd = $seoService->generateJsonLdString($seo, $profile);
        $robotsTxt = $seoService->generateRobotsContent($seo);
        $canonicalUrl = rtrim(config('app.url') ?: url('/'), '/');

        return view('admin.seo.edit', compact(
            'seo',
            'profile',
            'checklist',
            'counts',
            'jsonLd',
            'robotsTxt',
            'canonicalUrl'
        ));
    }

    /**
     * Update the SEO settings.
     */
    public function update(SeoUpdateRequest $request, SeoSettingService $seoService): RedirectResponse|JsonResponse
    {
        $seo = $seoService->updateSettings(
            $request->validated(),
            $request->file('og_image'),
            $request->boolean('remove_og_image'),
            $request->file('twitter_image'),
            $request->boolean('remove_twitter_image')
        );

        cache()->flush();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'SEO management configuration updated successfully.',
                'seo' => $seo,
            ]);
        }

        return redirect()->route('admin.seo.edit')
            ->with('status', 'SEO management configuration updated successfully.')
            ->with('success', 'SEO management configuration updated successfully.');
    }
}


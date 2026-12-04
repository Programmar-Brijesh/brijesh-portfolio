<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WebsiteSettingUpdateRequest;
use App\Services\WebsiteSettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WebsiteSettingController extends Controller
{
    /**
     * Display the website configuration interface.
     */
    public function edit(WebsiteSettingService $websiteService): View
    {
        $websiteSetting = $websiteService->getSettings();

        return view('admin.website-settings.edit', compact('websiteSetting'));
    }

    /**
     * Update the website configuration settings.
     */
    public function update(
        WebsiteSettingUpdateRequest $request,
        WebsiteSettingService $websiteService
    ): RedirectResponse|JsonResponse {
        $websiteSetting = $websiteService->updateSettings(
            $request->validated(),
            $request->file('navbar_logo'),
            $request->boolean('remove_navbar_logo'),
            $request->file('favicon'),
            $request->boolean('remove_favicon'),
            $request->file('footer_logo'),
            $request->boolean('remove_footer_logo')
        );

        cache()->flush();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Website configuration updated successfully.',
                'settings' => $websiteSetting,
            ]);
        }

        return redirect()->route('admin.website-settings.edit')
            ->with('status', 'Website configuration updated successfully.')
            ->with('success', 'Website configuration updated successfully.');
    }
}


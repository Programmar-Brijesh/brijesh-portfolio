<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProfileUpdateRequest;
use App\Services\ProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the portfolio profile edit form.
     */
    public function edit(ProfileService $profileService): View
    {
        $profile = $profileService->getProfile();

        return view('admin.profile.edit', [
            'profile' => $profile,
        ]);
    }

    /**
     * Update the portfolio profile information.
     */
    public function update(ProfileUpdateRequest $request, ProfileService $profileService): RedirectResponse|JsonResponse
    {
        $profile = $profileService->updateProfile(
            $request->validated(),
            $request->file('profile_image'),
            $request->boolean('remove_profile_image')
        );

        cache()->flush();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Profile information updated successfully.',
                'profile' => $profile,
                'profile_image_url' => $profile->profile_image_url,
            ]);
        }

        return redirect()->route('admin.profile.edit')
            ->with('status', 'Profile information updated successfully.');
    }
}



<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BulkDeleteRequest;
use App\Http\Requests\Admin\ExperienceStoreRequest;
use App\Http\Requests\Admin\ExperienceUpdateRequest;
use App\Models\Experience;
use App\Services\ExperienceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    /**
     * Display a paginated listing of professional experiences.
     */
    public function index(Request $request, ExperienceService $experienceService): View|JsonResponse
    {
        $experiences = $experienceService->listExperiences($request->all(), 10);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.experiences._table', [
                    'experiences' => $experiences,
                    'filters' => $request->all(),
                ])->render(),
                'total' => $experiences->total(),
                'first_item' => $experiences->firstItem() ?? 0,
                'last_item' => $experiences->lastItem() ?? 0,
            ]);
        }

        return view('admin.experiences.index', [
            'experiences' => $experiences,
            'filters' => $request->all(),
        ]);
    }

    /**
     * Show the form for creating a new experience.
     */
    public function create(): View
    {
        return view('admin.experiences.create', [
            'experience' => new Experience([
                'employment_type' => 'Full-time',
                'work_mode' => 'On-site',
                'is_current' => false,
                'is_published' => true,
                'is_featured' => false,
                'display_order' => 0,
            ]),
        ]);
    }

    /**
     * Store a newly created experience in storage.
     */
    public function store(ExperienceStoreRequest $request, ExperienceService $experienceService): RedirectResponse|JsonResponse
    {
        $experience = $experienceService->createExperience(
            $request->validated(),
            $request->file('company_logo')
        );

        cache()->flush();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Experience at '{$experience->company_name}' added successfully.",
                'experience' => $experience,
                'redirect' => route('admin.experiences.index'),
            ]);
        }

        return redirect()->route('admin.experiences.index')
            ->with('status', "Experience at '{$experience->company_name}' added successfully.");
    }

    /**
     * Display the specified experience preview.
     */
    public function show(Experience $experience): View
    {
        return view('admin.experiences.show', [
            'experience' => $experience,
        ]);
    }

    /**
     * Show the form for editing the specified experience.
     */
    public function edit(Experience $experience): View
    {
        return view('admin.experiences.edit', [
            'experience' => $experience,
        ]);
    }

    /**
     * Update the specified experience in storage.
     */
    public function update(
        ExperienceUpdateRequest $request,
        Experience $experience,
        ExperienceService $experienceService
    ): RedirectResponse|JsonResponse {
        $experienceService->updateExperience(
            $experience,
            $request->validated(),
            $request->file('company_logo'),
            $request->boolean('remove_logo')
        );

        cache()->flush();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Experience at '{$experience->company_name}' updated successfully.",
                'experience' => $experience->fresh(),
                'redirect' => route('admin.experiences.index'),
            ]);
        }

        return redirect()->route('admin.experiences.index')
            ->with('status', "Experience at '{$experience->company_name}' updated successfully.");
    }

    /**
     * Remove the specified experience from storage.
     */
    public function destroy(Experience $experience, ExperienceService $experienceService): RedirectResponse|JsonResponse
    {
        $company = $experience->company_name;
        $id = $experience->id;
        $experienceService->deleteExperience($experience);

        cache()->flush();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Experience at '{$company}' deleted successfully.",
                'id' => $id,
                'total' => Experience::count(),
            ]);
        }

        return redirect()->route('admin.experiences.index')
            ->with('status', "Experience at '{$company}' deleted successfully.");
    }

    /**
     * Bulk delete selected experiences.
     */
    public function bulkDestroy(BulkDeleteRequest $request, ExperienceService $experienceService): RedirectResponse|JsonResponse
    {
        $ids = $request->validated('ids');
        $deleted = $experienceService->bulkDeleteExperiences($ids);

        cache()->flush();

        if ($deleted === 0) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No experience records were deleted. Selected items may no longer exist.',
                ], 404);
            }

            return redirect()
                ->route('admin.experiences.index')
                ->with('error', 'No experience records were deleted. Selected items may no longer exist.');
        }

        $label = $deleted === 1 ? '1 experience record' : "{$deleted} experience records";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Successfully deleted {$label}.",
                'deleted_ids' => $ids,
                'count' => $deleted,
                'total' => Experience::count(),
            ]);
        }

        return redirect()
            ->route('admin.experiences.index')
            ->with('status', "Successfully deleted {$label}.");
    }

    /**
     * Toggle the published status of the experience.
     */
    public function togglePublished(Experience $experience): JsonResponse|RedirectResponse
    {
        $experience->is_published = ! $experience->is_published;
        $experience->save();

        cache()->flush();

        $statusText = $experience->is_published ? 'published' : 'moved to drafts';
        $message = "Experience at '{$experience->company_name}' {$statusText}.";

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'is_published' => (bool) $experience->is_published,
            ]);
        }

        return redirect()->back()->with('status', $message);
    }
}



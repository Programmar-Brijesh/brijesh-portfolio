<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BulkDeleteRequest;
use App\Http\Requests\Admin\EducationStoreRequest;
use App\Http\Requests\Admin\EducationUpdateRequest;
use App\Models\Education;
use App\Services\EducationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EducationController extends Controller
{
    /**
     * Display a paginated listing of education records.
     */
    public function index(Request $request, EducationService $educationService): View|JsonResponse
    {
        $educations = $educationService->listEducations($request->all(), 10);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.educations._table', [
                    'educations' => $educations,
                    'filters' => $request->all(),
                ])->render(),
                'total' => $educations->total(),
                'first_item' => $educations->firstItem() ?? 0,
                'last_item' => $educations->lastItem() ?? 0,
            ]);
        }

        return view('admin.educations.index', [
            'educations' => $educations,
            'filters' => $request->all(),
        ]);
    }

    /**
     * Show the form for creating a new education record.
     */
    public function create(): View
    {
        return view('admin.educations.create', [
            'education' => new Education([
                'education_level' => "Bachelor's",
                'is_current' => false,
                'is_published' => true,
                'display_order' => 0,
            ]),
        ]);
    }

    /**
     * Store a newly created education record in storage.
     */
    public function store(EducationStoreRequest $request, EducationService $educationService): RedirectResponse|JsonResponse
    {
        $education = $educationService->createEducation(
            $request->validated(),
            $request->file('institution_logo')
        );

        cache()->flush();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Education at '{$education->institution_name}' added successfully.",
                'education' => $education,
                'redirect' => route('admin.educations.index'),
            ]);
        }

        return redirect()->route('admin.educations.index')
            ->with('status', "Education at '{$education->institution_name}' added successfully.");
    }

    /**
     * Display the specified education record.
     */
    public function show(Education $education): View
    {
        return view('admin.educations.show', [
            'education' => $education,
        ]);
    }

    /**
     * Show the form for editing the specified education record.
     */
    public function edit(Education $education): View
    {
        return view('admin.educations.edit', [
            'education' => $education,
        ]);
    }

    /**
     * Update the specified education record in storage.
     */
    public function update(
        EducationUpdateRequest $request,
        Education $education,
        EducationService $educationService
    ): RedirectResponse|JsonResponse {
        $educationService->updateEducation(
            $education,
            $request->validated(),
            $request->file('institution_logo'),
            $request->boolean('remove_logo')
        );

        cache()->flush();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Education at '{$education->institution_name}' updated successfully.",
                'education' => $education->fresh(),
                'redirect' => route('admin.educations.index'),
            ]);
        }

        return redirect()->route('admin.educations.index')
            ->with('status', "Education at '{$education->institution_name}' updated successfully.");
    }

    /**
     * Remove the specified education record from storage.
     */
    public function destroy(Education $education, EducationService $educationService): RedirectResponse|JsonResponse
    {
        $institution = $education->institution_name;
        $id = $education->id;
        $educationService->deleteEducation($education);

        cache()->flush();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Education at '{$institution}' deleted successfully.",
                'id' => $id,
                'total' => Education::count(),
            ]);
        }

        return redirect()->route('admin.educations.index')
            ->with('status', "Education at '{$institution}' deleted successfully.");
    }

    /**
     * Bulk delete selected educations.
     */
    public function bulkDestroy(BulkDeleteRequest $request, EducationService $educationService): RedirectResponse|JsonResponse
    {
        $ids = $request->validated('ids');
        $deleted = $educationService->bulkDeleteEducations($ids);

        cache()->flush();

        if ($deleted === 0) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No education records were deleted. Selected items may no longer exist.',
                ], 404);
            }

            return redirect()
                ->route('admin.educations.index')
                ->with('error', 'No education records were deleted. Selected items may no longer exist.');
        }

        $label = $deleted === 1 ? '1 education record' : "{$deleted} education records";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Successfully deleted {$label}.",
                'deleted_ids' => $ids,
                'count' => $deleted,
                'total' => Education::count(),
            ]);
        }

        return redirect()
            ->route('admin.educations.index')
            ->with('status', "Successfully deleted {$label}.");
    }

    /**
     * Toggle the published status of the education record.
     */
    public function togglePublished(Education $education): JsonResponse|RedirectResponse
    {
        $education->is_published = ! $education->is_published;
        $education->save();

        cache()->flush();

        $statusText = $education->is_published ? 'published' : 'moved to drafts';
        $message = "Education at '{$education->institution_name}' {$statusText}.";

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'is_published' => (bool) $education->is_published,
            ]);
        }

        return redirect()->back()->with('status', $message);
    }
}



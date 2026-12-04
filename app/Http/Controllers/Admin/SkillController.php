<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BulkDeleteRequest;
use App\Http\Requests\Admin\SkillStoreRequest;
use App\Http\Requests\Admin\SkillUpdateRequest;
use App\Models\Skill;
use App\Services\SkillService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SkillController extends Controller
{
    /**
     * Display a paginated listing of skills with search and filters.
     */
    public function index(Request $request, SkillService $skillService): View|JsonResponse
    {
        $skills = $skillService->listSkills($request->all(), 12);
        $categories = $skillService->getAllCategories();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.skills._table', [
                    'skills' => $skills,
                    'categories' => $categories,
                    'filters' => $request->all(),
                ])->render(),
                'total' => $skills->total(),
                'first_item' => $skills->firstItem() ?? 0,
                'last_item' => $skills->lastItem() ?? 0,
            ]);
        }

        return view('admin.skills.index', [
            'skills' => $skills,
            'categories' => $categories,
            'filters' => $request->all(),
        ]);
    }

    /**
     * Show the form for creating a new skill.
     */
    public function create(SkillService $skillService): View
    {
        $categories = $skillService->getAllCategories();

        return view('admin.skills.create', [
            'skill' => new Skill([
                'proficiency_level' => 'Intermediate',
                'proficiency_percentage' => 80,
                'is_published' => true,
                'is_featured' => false,
                'display_order' => 0,
            ]),
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created skill in storage.
     */
    public function store(SkillStoreRequest $request, SkillService $skillService): RedirectResponse|JsonResponse
    {
        $skill = $skillService->createSkill($request->validated());

        cache()->flush();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Skill '{$skill->name}' added successfully.",
                'skill' => $skill,
                'redirect' => route('admin.skills.index'),
            ]);
        }

        return redirect()
            ->route('admin.skills.index')
            ->with('status', "Skill '{$skill->name}' added successfully.");
    }

    /**
     * Display the specified skill preview.
     */
    public function show(Skill $skill): View
    {
        return view('admin.skills.show', [
            'skill' => $skill,
        ]);
    }

    /**
     * Show the form for editing the specified skill.
     */
    public function edit(Skill $skill, SkillService $skillService): View
    {
        $categories = $skillService->getAllCategories();

        return view('admin.skills.edit', [
            'skill' => $skill,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified skill in storage.
     */
    public function update(SkillUpdateRequest $request, Skill $skill, SkillService $skillService): RedirectResponse|JsonResponse
    {
        $skillService->updateSkill($skill, $request->validated());

        cache()->flush();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Skill '{$skill->name}' updated successfully.",
                'skill' => $skill->fresh(),
                'redirect' => route('admin.skills.index'),
            ]);
        }

        return redirect()
            ->route('admin.skills.index')
            ->with('status', "Skill '{$skill->name}' updated successfully.");
    }

    /**
     * Remove the specified skill from storage.
     */
    public function destroy(Skill $skill, SkillService $skillService): RedirectResponse|JsonResponse
    {
        $name = $skill->name;
        $id = $skill->id;
        $skillService->deleteSkill($skill);

        cache()->flush();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Skill '{$name}' deleted successfully.",
                'id' => $id,
                'total' => Skill::count(),
            ]);
        }

        return redirect()
            ->route('admin.skills.index')
            ->with('status', "Skill '{$name}' deleted successfully.");
    }

    /**
     * Bulk delete selected skills.
     */
    public function bulkDestroy(BulkDeleteRequest $request, SkillService $skillService): RedirectResponse|JsonResponse
    {
        $ids = $request->validated('ids');
        $deleted = $skillService->bulkDeleteSkills($ids);

        cache()->flush();

        if ($deleted === 0) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No skills were deleted. Selected items may no longer exist.',
                ], 404);
            }

            return redirect()
                ->route('admin.skills.index')
                ->with('error', 'No skills were deleted. Selected items may no longer exist.');
        }

        $label = $deleted === 1 ? '1 skill' : "{$deleted} skills";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Successfully deleted {$label}.",
                'deleted_ids' => $ids,
                'count' => $deleted,
                'total' => Skill::count(),
            ]);
        }

        return redirect()
            ->route('admin.skills.index')
            ->with('status', "Successfully deleted {$label}.");
    }

    /**
     * Toggle the published status of the skill.
     */
    public function togglePublished(Skill $skill): JsonResponse|RedirectResponse
    {
        $skill->is_published = ! $skill->is_published;
        $skill->save();

        cache()->flush();

        $statusText = $skill->is_published ? 'published' : 'moved to drafts';
        $message = "Skill '{$skill->name}' {$statusText}.";

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'is_published' => (bool) $skill->is_published,
            ]);
        }

        return redirect()->back()->with('status', $message);
    }

    /**
     * Toggle the featured status of the skill.
     */
    public function toggleFeatured(Skill $skill): JsonResponse|RedirectResponse
    {
        $skill->is_featured = ! $skill->is_featured;
        $skill->save();

        cache()->flush();

        $statusText = $skill->is_featured ? 'marked as featured' : 'unmarked as featured';
        $message = "Skill '{$skill->name}' {$statusText}.";

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'is_featured' => (bool) $skill->is_featured,
            ]);
        }

        return redirect()->back()->with('status', $message);
    }
}


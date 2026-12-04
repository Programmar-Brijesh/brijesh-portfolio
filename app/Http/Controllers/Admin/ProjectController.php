<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BulkDeleteRequest;
use App\Http\Requests\Admin\ProjectStoreRequest;
use App\Http\Requests\Admin\ProjectUpdateRequest;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display a paginated listing of projects with search and filters.
     */
    public function index(Request $request, ProjectService $projectService): View|JsonResponse
    {
        $projects = $projectService->listProjects($request->all(), 10);
        $categories = Project::distinct()->pluck('category')->filter()->values()->all();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.projects._table', [
                    'projects' => $projects,
                    'categories' => $categories,
                    'filters' => $request->all(),
                ])->render(),
                'total' => $projects->total(),
                'first_item' => $projects->firstItem() ?? 0,
                'last_item' => $projects->lastItem() ?? 0,
            ]);
        }

        return view('admin.projects.index', [
            'projects' => $projects,
            'categories' => $categories,
            'filters' => $request->all(),
        ]);
    }

    /**
     * Show the form for creating a new project.
     */
    public function create(): View
    {
        $categories = Project::distinct()->pluck('category')->filter()->values()->all();

        return view('admin.projects.create', [
            'project' => new Project(),
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(ProjectStoreRequest $request, ProjectService $projectService): RedirectResponse|JsonResponse
    {
        $project = $projectService->createProject(
            $request->validated(),
            $request->file('thumbnail')
        );

        cache()->flush();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Project '{$project->title}' created successfully.",
                'project' => $project,
                'redirect' => route('admin.projects.index'),
            ]);
        }

        return redirect()->route('admin.projects.index')
            ->with('status', "Project '{$project->title}' created successfully.");
    }

    /**
     * Display the specified project preview.
     */
    public function show(Project $project): View
    {
        return view('admin.projects.show', [
            'project' => $project,
        ]);
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(Project $project): View
    {
        $categories = Project::distinct()->pluck('category')->filter()->values()->all();

        return view('admin.projects.edit', [
            'project' => $project,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified project in storage.
     */
    public function update(ProjectUpdateRequest $request, Project $project, ProjectService $projectService): RedirectResponse|JsonResponse
    {
        $projectService->updateProject(
            $project,
            $request->validated(),
            $request->file('thumbnail'),
            $request->boolean('remove_thumbnail')
        );

        cache()->flush();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Project '{$project->title}' updated successfully.",
                'project' => $project->fresh(),
                'redirect' => route('admin.projects.index'),
            ]);
        }

        return redirect()->route('admin.projects.index')
            ->with('status', "Project '{$project->title}' updated successfully.");
    }

    /**
     * Remove the specified project from storage.
     */
    public function destroy(Project $project, ProjectService $projectService): RedirectResponse|JsonResponse
    {
        $title = $project->title;
        $id = $project->id;
        $projectService->deleteProject($project);

        cache()->flush();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Project '{$title}' deleted successfully.",
                'id' => $id,
                'total' => Project::count(),
            ]);
        }

        return redirect()->route('admin.projects.index')
            ->with('status', "Project '{$title}' deleted successfully.");
    }

    /**
     * Bulk delete selected projects.
     */
    public function bulkDestroy(BulkDeleteRequest $request, ProjectService $projectService): RedirectResponse|JsonResponse
    {
        $ids = $request->validated('ids');
        $deleted = $projectService->bulkDeleteProjects($ids);

        cache()->flush();

        if ($deleted === 0) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No projects were deleted. Selected items may no longer exist.',
                ], 404);
            }

            return redirect()
                ->route('admin.projects.index')
                ->with('error', 'No projects were deleted. Selected items may no longer exist.');
        }

        $label = $deleted === 1 ? '1 project' : "{$deleted} projects";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Successfully deleted {$label}.",
                'deleted_ids' => $ids,
                'count' => $deleted,
                'total' => Project::count(),
            ]);
        }

        return redirect()
            ->route('admin.projects.index')
            ->with('status', "Successfully deleted {$label}.");
    }

    /**
     * Toggle the published status of the project.
     */
    public function togglePublished(Project $project): JsonResponse|RedirectResponse
    {
        $project->is_published = ! $project->is_published;
        $project->save();

        cache()->flush();

        $statusText = $project->is_published ? 'published' : 'moved to drafts';
        $message = "Project '{$project->title}' {$statusText}.";

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'is_published' => (bool) $project->is_published,
            ]);
        }

        return redirect()->back()->with('status', $message);
    }

    /**
     * Toggle the featured status of the project.
     */
    public function toggleFeatured(Project $project): JsonResponse|RedirectResponse
    {
        $project->is_featured = ! $project->is_featured;
        $project->save();

        cache()->flush();

        $statusText = $project->is_featured ? 'marked as featured' : 'unmarked as featured';
        $message = "Project '{$project->title}' {$statusText}.";

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'is_featured' => (bool) $project->is_featured,
            ]);
        }

        return redirect()->back()->with('status', $message);
    }
}



<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Project::with(['manager', 'employees'])->withCount('tasks')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('manager_id'), fn ($q) => $q->where('manager_id', $request->manager_id))
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->search.'%'));

        return ProjectResource::collection(
            $query->orderByDesc('created_at')->paginate($request->integer('per_page', 15))
        );
    }

    public function store(StoreProjectRequest $request): JsonResponse
    {
        $data = $request->validated();

        $project = Project::create(collect($data)->except('employee_ids')->toArray());

        if (! empty($data['employee_ids'])) {
            $project->employees()->attach($data['employee_ids']);
        }

        return response()->json([
            'message' => 'تم إنشاء المشروع بنجاح.',
            'project' => new ProjectResource($project->load(['manager', 'employees'])),
        ], 201);
    }

    public function show(Project $project): JsonResponse
    {
        return response()->json([
            'project' => new ProjectResource($project->load(['manager', 'employees.user', 'tasks.assignee.user'])->loadCount('tasks')),
        ]);
    }

    public function update(Request $request, Project $project): JsonResponse
    {
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'manager_id' => ['sometimes', 'exists:users,id'],
            'status' => ['sometimes', 'in:planning,active,on_hold,completed,cancelled'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'employee_ids' => ['nullable', 'array'],
            'employee_ids.*' => ['exists:employees,id'],
        ]);

        $project->update(collect($data)->except('employee_ids')->toArray());

        if (array_key_exists('employee_ids', $data)) {
            $project->employees()->sync($data['employee_ids'] ?? []);
        }

        return response()->json([
            'message' => 'تم تحديث المشروع بنجاح.',
            'project' => new ProjectResource($project->fresh()->load(['manager', 'employees'])),
        ]);
    }

    public function destroy(Project $project): JsonResponse
    {
        $project->delete();

        return response()->json(['message' => 'تم حذف المشروع بنجاح.']);
    }
}

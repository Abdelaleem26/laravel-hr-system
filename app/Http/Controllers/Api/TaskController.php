<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $query = Task::with(['project', 'assignee.user', 'creator'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('priority'), fn ($q) => $q->where('priority', $request->priority))
            ->when($request->filled('project_id'), fn ($q) => $q->where('project_id', $request->project_id))
            ->when($request->filled('assigned_to'), fn ($q) => $q->where('assigned_to', $request->assigned_to));

        if ($user->hasRole('employee') && ! $user->hasAnyRole(['admin', 'hr', 'manager'])) {
            $query->where('assigned_to', $user->employee?->id);
        }

        return TaskResource::collection(
            $query->orderByDesc('created_at')->paginate($request->integer('per_page', 15))
        );
    }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = Task::create(array_merge($request->validated(), [
            'created_by' => $request->user()->id,
            'status' => 'todo',
        ]));

        return response()->json([
            'message' => 'تم إنشاء المهمة بنجاح.',
            'task' => new TaskResource($task->load(['project', 'assignee.user'])),
        ], 201);
    }

    public function show(Task $task): JsonResponse
    {
        $this->authorize('view', $task);

        return response()->json([
            'task' => new TaskResource($task->load(['project', 'assignee.user', 'creator'])),
        ]);
    }

    public function update(Request $request, Task $task): JsonResponse
    {
        $this->authorize('update', $task);

        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assigned_to' => ['sometimes', 'exists:employees,id'],
            'status' => ['sometimes', 'in:todo,in_progress,review,done,cancelled'],
            'priority' => ['sometimes', 'in:low,medium,high,urgent'],
            'due_date' => ['nullable', 'date'],
        ]);

        $task->update($data);

        if (($data['status'] ?? null) === 'done' && ! $task->completed_at) {
            $task->update(['completed_at' => now()]);
        }

        return response()->json([
            'message' => 'تم تحديث المهمة بنجاح.',
            'task' => new TaskResource($task->fresh()->load(['project', 'assignee.user'])),
        ]);
    }

    public function destroy(Task $task): JsonResponse
    {
        $task->delete();

        return response()->json(['message' => 'تم حذف المهمة بنجاح.']);
    }

    public function myTasks(Request $request): AnonymousResourceCollection
    {
        $employee = $request->user()->employee;

        if (! $employee) {
            return response()->json(['message' => 'لا يوجد ملف موظف مرتبط بحسابك.'], 404);
        }

        $query = $employee->tasks()->with(['project', 'creator'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderByRaw("CASE WHEN due_date IS NULL THEN 1 ELSE 0 END, due_date ASC");

        return TaskResource::collection(
            $query->paginate($request->integer('per_page', 15))
        );
    }
}

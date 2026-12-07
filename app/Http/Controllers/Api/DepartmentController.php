<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Resources\DepartmentResource;
use App\Models\Department;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Department::with('manager')->withCount(['employees', 'positions']);

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        return DepartmentResource::collection(
            $query->orderBy('name')->paginate($request->integer('per_page', 15))
        );
    }

    public function store(StoreDepartmentRequest $request): JsonResponse
    {
        $department = Department::create($request->validated());

        return response()->json([
            'message' => 'تم إنشاء القسم بنجاح.',
            'department' => new DepartmentResource($department->load('manager')),
        ], 201);
    }

    public function show(Department $department): JsonResponse
    {
        return response()->json([
            'department' => new DepartmentResource(
                $department->load(['manager', 'positions', 'employees.user'])->loadCount(['employees', 'positions'])
            ),
        ]);
    }

    public function update(Request $request, Department $department): JsonResponse
    {
        $this->authorize('update', $department);

        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'code' => ['sometimes', 'string', 'max:20', 'unique:departments,code,'.$department->id],
            'description' => ['nullable', 'string'],
            'manager_id' => ['nullable', 'exists:users,id'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $department->update($data);

        return response()->json([
            'message' => 'تم تحديث القسم بنجاح.',
            'department' => new DepartmentResource($department->fresh()->load('manager')),
        ]);
    }

    public function destroy(Department $department): JsonResponse
    {
        if ($department->employees()->count() > 0) {
            return response()->json(['message' => 'لا يمكن حذف قسم به موظفون.'], 422);
        }

        $department->delete();

        return response()->json(['message' => 'تم حذف القسم بنجاح.']);
    }
}

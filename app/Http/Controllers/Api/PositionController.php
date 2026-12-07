<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePositionRequest;
use App\Http\Resources\PositionResource;
use App\Models\Position;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Position::with('department')->withCount('employees');

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        return PositionResource::collection(
            $query->orderBy('title')->paginate($request->integer('per_page', 15))
        );
    }

    public function store(StorePositionRequest $request): JsonResponse
    {
        $position = Position::create($request->validated());

        return response()->json([
            'message' => 'تم إنشاء المنصب بنجاح.',
            'position' => new PositionResource($position->load('department')),
        ], 201);
    }

    public function show(Position $position): JsonResponse
    {
        return response()->json([
            'position' => new PositionResource($position->load(['department', 'employees.user'])),
        ]);
    }

    public function update(Request $request, Position $position): JsonResponse
    {
        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'department_id' => ['sometimes', 'exists:departments,id'],
            'level' => ['sometimes', 'in:junior,mid,senior,lead'],
            'base_salary' => ['sometimes', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $position->update($data);

        return response()->json([
            'message' => 'تم تحديث المنصب بنجاح.',
            'position' => new PositionResource($position->fresh()->load('department')),
        ]);
    }

    public function destroy(Position $position): JsonResponse
    {
        if ($position->employees()->count() > 0) {
            return response()->json(['message' => 'لا يمكن حذف منصب مرتبط بموظفين.'], 422);
        }

        $position->delete();

        return response()->json(['message' => 'تم حذف المنصب بنجاح.']);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LeaveTypeResource;
use App\Models\LeaveType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

use Illuminate\Http\Request;

class LeaveTypeController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = LeaveType::query();

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        return LeaveTypeResource::collection(
            $query->orderBy('name')->paginate($request->integer('per_page', 15))
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:leave_types,code'],
            'days_per_year' => ['required', 'integer', 'min:0', 'max:365'],
            'description' => ['nullable', 'string'],
            'is_paid' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $type = LeaveType::create($data);

        return response()->json([
            'message' => 'تم إنشاء نوع الإجازة بنجاح.',
            'leave_type' => new LeaveTypeResource($type),
        ], 201);
    }

    public function show(LeaveType $leaveType): JsonResponse
    {
        return response()->json(['leave_type' => new LeaveTypeResource($leaveType)]);
    }

    public function update(Request $request, LeaveType $leaveType): JsonResponse
    {
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'code' => ['sometimes', 'string', 'max:20', 'unique:leave_types,code,'.$leaveType->id],
            'days_per_year' => ['sometimes', 'integer', 'min:0', 'max:365'],
            'description' => ['nullable', 'string'],
            'is_paid' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $leaveType->update($data);

        return response()->json([
            'message' => 'تم تحديث نوع الإجازة بنجاح.',
            'leave_type' => new LeaveTypeResource($leaveType->fresh()),
        ]);
    }

    public function destroy(LeaveType $leaveType): JsonResponse
    {
        if ($leaveType->leaveRequests()->count() > 0) {
            return response()->json(['message' => 'لا يمكن حذف نوع إجازة مرتبط بطلبات.'], 422);
        }

        $leaveType->delete();

        return response()->json(['message' => 'تم حذف نوع الإجازة بنجاح.']);
    }
}

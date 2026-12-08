<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApproveLeaveRequest;
use App\Http\Requests\StoreLeaveRequest;
use App\Http\Resources\LeaveRequestResource;
use App\Models\LeaveRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $query = LeaveRequest::with(['employee.user', 'leaveType', 'approver'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('employee_id'), fn ($q) => $q->where('employee_id', $request->employee_id))
            ->when($request->filled('leave_type_id'), fn ($q) => $q->where('leave_type_id', $request->leave_type_id));

        // الموظف العادي يرى طلباته فقط، والمدير يرى طلبات قسمه
        if ($user->hasRole('employee') && ! $user->hasAnyRole(['admin', 'hr', 'manager'])) {
            $query->where('employee_id', $user->employee?->id);
        } elseif ($user->hasRole('manager') && ! $user->hasAnyRole(['admin', 'hr'])) {
            $query->whereHas('employee', fn ($q) => $q->where('department_id', $user->employee?->department_id));
        }

        return LeaveRequestResource::collection(
            $query->orderByDesc('created_at')->paginate($request->integer('per_page', 15))
        );
    }

    public function store(StoreLeaveRequest $request): JsonResponse
    {
        $employee = $request->user()->employee;

        if (! $employee) {
            return response()->json(['message' => 'لا يوجد ملف موظف مرتبط بحسابك.'], 404);
        }

        $data = $request->validated();
        $start = \Carbon\Carbon::parse($data['start_date']);
        $end = \Carbon\Carbon::parse($data['end_date']);
        $totalDays = LeaveRequest::calculateDays(
            $start,
            $end,
            \App\Models\Holiday::datesBetween($start, $end)
        );

        // تحقق من الرصيد السنوي
        $type = \App\Models\LeaveType::findOrFail($data['leave_type_id']);
        $used = $employee->usedLeaveDays($type->id, (int) $start->year);
        if ($used + $totalDays > $type->days_per_year) {
            return response()->json([
                'message' => 'رصيد إجازاتك لا يكفي.',
                'balance' => ['used' => $used, 'total' => $type->days_per_year, 'remaining' => $type->days_per_year - $used],
            ], 422);
        }

        // منع تداخل الإجازات
        $overlap = $employee->leaveRequests()
            ->whereIn('status', ['pending', 'approved'])
            ->where('start_date', '<=', $end)
            ->where('end_date', '>=', $start)
            ->exists();

        if ($overlap) {
            return response()->json(['message' => 'لديك طلب إجازة متداخل مع هذه الفترة.'], 422);
        }

        $leave = LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type_id' => $data['leave_type_id'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'total_days' => $totalDays,
            'reason' => $data['reason'],
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'تم إرسال طلب الإجازة بنجاح.',
            'leave_request' => new LeaveRequestResource($leave->load(['employee.user', 'leaveType'])),
        ], 201);
    }

    public function show(LeaveRequest $leaveRequest): JsonResponse
    {
        $this->authorize('view', $leaveRequest);

        return response()->json([
            'leave_request' => new LeaveRequestResource($leaveRequest->load(['employee.user', 'leaveType', 'approver'])),
        ]);
    }

    public function decide(ApproveLeaveRequest $request, LeaveRequest $leaveRequest): JsonResponse
    {
        if ($leaveRequest->status->value !== 'pending') {
            return response()->json(['message' => 'هذا الطلب تم البت فيه مسبقاً.'], 422);
        }

        if ($request->action === 'approve') {
            $leaveRequest->approve($request->user());
            $message = 'تم اعتماد طلب الإجازة بنجاح.';
        } else {
            $leaveRequest->reject($request->user(), $request->rejection_reason);
            $message = 'تم رفض طلب الإجازة.';
        }

        return response()->json([
            'message' => $message,
            'leave_request' => new LeaveRequestResource($leaveRequest->fresh()->load(['employee.user', 'leaveType', 'approver'])),
        ]);
    }

    public function cancel(Request $request, LeaveRequest $leaveRequest): JsonResponse
    {
        $this->authorize('cancel', $leaveRequest);

        $leaveRequest->update(['status' => 'cancelled']);

        return response()->json([
            'message' => 'تم إلغاء طلب الإجازة.',
            'leave_request' => new LeaveRequestResource($leaveRequest->fresh()->load(['employee.user', 'leaveType'])),
        ]);
    }

    /** رصيد إجازات الموظف الحالي */
    public function myBalance(Request $request): JsonResponse
    {
        $employee = $request->user()->employee;

        if (! $employee) {
            return response()->json(['message' => 'لا يوجد ملف موظف مرتبط بحسابك.'], 404);
        }

        $year = $request->integer('year', now()->year);

        $balances = \App\Models\LeaveType::where('is_active', true)->get()->map(function ($type) use ($employee, $year) {
            $used = $employee->usedLeaveDays($type->id, $year);

            return [
                'leave_type' => $type->name,
                'code' => $type->code,
                'total' => $type->days_per_year,
                'used' => $used,
                'remaining' => max(0, $type->days_per_year - $used),
            ];
        });

        return response()->json(['year' => $year, 'balances' => $balances]);
    }
}

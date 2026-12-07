<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAttendanceRequest;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Attendance::class);

        $query = Attendance::with('employee.user')
            ->when($request->filled('employee_id'), fn ($q) => $q->where('employee_id', $request->employee_id))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('date', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('date', '<=', $request->to))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status));

        return AttendanceResource::collection(
            $query->orderByDesc('date')->paginate($request->integer('per_page', 20))
        );
    }

    /** تسجيل دخول / خروج الموظف لنفسه */
    public function check(StoreAttendanceRequest $request): JsonResponse
    {
        $employee = $request->user()->employee;

        if (! $employee) {
            return response()->json(['message' => 'لا يوجد ملف موظف مرتبط بحسابك.'], 404);
        }

        $today = now()->toDateString();

        // whereDate عشان التاريخ متخزن بصيغة datetime في SQLite
        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->first();

        if (! $attendance) {
            $attendance = Attendance::create([
                'employee_id' => $employee->id,
                'date' => $today,
                'status' => 'present',
            ]);
        }

        // بعد 9 الصبح = تأخير (حسب اللائحة)
        if ($request->type === 'check_in') {
            if ($attendance->check_in) {
                return response()->json(['message' => 'تم تسجيل الدخول مسبقاً اليوم.', 'attendance' => new AttendanceResource($attendance)], 422);
            }

            $now = now()->format('H:i:s');
            $attendance->update([
                'check_in' => $now,
                'status' => $now > '09:00:00' ? 'late' : 'present',
                'late_minutes' => $now > '09:00:00'
                    ? (int) now()->copy()->setTime(9, 0)->diffInMinutes(now(), true)
                    : 0,
            ]);
        } else {
            if (! $attendance->check_in) {
                return response()->json(['message' => 'سجّل الدخول أولاً قبل تسجيل الخروج.'], 422);
            }

            if ($attendance->check_out) {
                return response()->json(['message' => 'تم تسجيل الخروج مسبقاً اليوم.', 'attendance' => new AttendanceResource($attendance)], 422);
            }

            $attendance->update(['check_out' => now()->format('H:i:s')]);
            $attendance->update(['work_hours' => $attendance->fresh()->calculateWorkHours()]);
        }

        return response()->json([
            'message' => $request->type === 'check_in' ? 'تم تسجيل الدخول بنجاح.' : 'تم تسجيل الخروج بنجاح.',
            'attendance' => new AttendanceResource($attendance->fresh()),
        ]);
    }

    /** حضور الموظف الحالي */
    public function myAttendance(Request $request): AnonymousResourceCollection
    {
        $employee = $request->user()->employee;

        if (! $employee) {
            return response()->json(['message' => 'لا يوجد ملف موظف مرتبط بحسابك.'], 404);
        }

        $query = $employee->attendances()
            ->when($request->filled('from'), fn ($q) => $q->whereDate('date', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('date', '<=', $request->to))
            ->orderByDesc('date');

        $summary = [
            'present_days' => (clone $query)->where('status', 'present')->count(),
            'late_days' => (clone $query)->where('status', 'late')->count(),
            'absent_days' => (clone $query)->where('status', 'absent')->count(),
            'total_hours' => (float) (clone $query)->sum('work_hours'),
        ];

        return AttendanceResource::collection($query->paginate($request->integer('per_page', 20)))
            ->additional(['summary' => $summary]);
    }

    public function show(Attendance $attendance): JsonResponse
    {
        $this->authorize('view', $attendance);

        return response()->json([
            'attendance' => new AttendanceResource($attendance->load('employee.user')),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Payroll;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function stats(Request $request): JsonResponse
    {
        $user = $request->user();

        $base = [
            'total_employees' => Employee::count(),
            'active_employees' => Employee::where('status', 'active')->count(),
            'total_departments' => \App\Models\Department::count(),
            'pending_leaves' => LeaveRequest::where('status', 'pending')->count(),
            'today_present' => Attendance::whereDate('date', today())->where('status', 'present')->count(),
            'today_late' => Attendance::whereDate('date', today())->where('status', 'late')->count(),
            'open_tasks' => Task::whereIn('status', ['todo', 'in_progress', 'review'])->count(),
            'overdue_tasks' => Task::where('status', '!=', 'done')->whereDate('due_date', '<', today())->count(),
            'payroll_this_month' => (float) Payroll::where('salary_month', now()->startOfMonth()->toDateString())->sum('net_salary'),
            'leaves_by_status' => LeaveRequest::selectRaw('status, COUNT(*) as count')->groupBy('status')->pluck('count', 'status'),
            'employees_by_department' => \App\Models\Department::withCount('employees')->get()->map(fn ($d) => [
                'department' => $d->name,
                'count' => $d->employees_count,
            ]),
        ];

        if ($user->hasRole('employee') && ! $user->hasAnyRole(['admin', 'hr', 'manager'])) {
            $employee = $user->employee;
            $base = [
                'my_tasks_open' => $employee ? $employee->tasks()->whereIn('status', ['todo', 'in_progress', 'review'])->count() : 0,
                'my_tasks_done' => $employee ? $employee->tasks()->where('status', 'done')->count() : 0,
                'my_pending_leaves' => $employee ? $employee->leaveRequests()->where('status', 'pending')->count() : 0,
                'my_attendance_this_month' => $employee ? $employee->attendances()->whereMonth('date', now()->month)->where('status', 'present')->count() : 0,
                'my_latest_payroll' => $employee ? $employee->payrolls()->latest('salary_month')->first()?->net_salary : null,
            ];
        }

        return response()->json(['stats' => $base]);
    }
}

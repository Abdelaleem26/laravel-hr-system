<?php

// كل الـ API هنا — v1. لو هنعمل v2 نبقى ننسخ من ده ونعدل.

use App\Http\Controllers\Api\AnnouncementController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\HolidayController;
use App\Http\Controllers\Api\LeaveRequestController;
use App\Http\Controllers\Api\LeaveTypeController;
use App\Http\Controllers\Api\PayrollController;
use App\Http\Controllers\Api\PositionController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // عامة
    Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');

    Route::middleware(['auth:sanctum'])->group(function () {

        // المصادقة
        Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
        Route::post('/auth/logout-all', [AuthController::class, 'logoutAll'])->name('auth.logout-all');
        Route::get('/auth/me', [AuthController::class, 'me'])->name('auth.me');
        Route::post('/auth/change-password', [AuthController::class, 'changePassword'])->name('auth.change-password');

        // لوحة التحكم
        Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');

        // الأقسام
        Route::apiResource('departments', DepartmentController::class);

        // المناصب
        Route::apiResource('positions', PositionController::class);

        // الموظفون
        Route::get('/employees/my-team', [EmployeeController::class, 'myTeam'])->name('employees.my-team');
        Route::apiResource('employees', EmployeeController::class);

        // الحضور والانصراف
        Route::get('/attendance/my', [AttendanceController::class, 'myAttendance'])->name('attendance.my');
        Route::post('/attendance/check', [AttendanceController::class, 'check'])->name('attendance.check');
        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/attendance/{attendance}', [AttendanceController::class, 'show'])->name('attendance.show');

        // أنواع الإجازات
        Route::apiResource('leave-types', LeaveTypeController::class);

        // العطلات الرسمية — بتتخصم من أيام الإجازة
        Route::get('/holidays', [HolidayController::class, 'index'])->name('holidays.index');

        // طلبات الإجازات
        Route::get('/leave-requests/my-balance', [LeaveRequestController::class, 'myBalance'])->name('leave-requests.my-balance');
        Route::post('/leave-requests/{leave_request}/decide', [LeaveRequestController::class, 'decide'])->name('leave-requests.decide');
        Route::post('/leave-requests/{leave_request}/cancel', [LeaveRequestController::class, 'cancel'])->name('leave-requests.cancel');
        Route::apiResource('leave-requests', LeaveRequestController::class)->except(['update', 'destroy']);

        // الرواتب
        Route::get('/payrolls/my', [PayrollController::class, 'myPayrolls'])->name('payrolls.my');
        Route::post('/payrolls/generate-month', [PayrollController::class, 'generateMonth'])->name('payrolls.generate-month');
        Route::post('/payrolls/{payroll}/mark-paid', [PayrollController::class, 'markPaid'])->name('payrolls.mark-paid');
        Route::apiResource('payrolls', PayrollController::class)->except(['destroy']);

        // المشاريع
        Route::apiResource('projects', ProjectController::class);

        // المهام
        Route::get('/tasks/my', [TaskController::class, 'myTasks'])->name('tasks.my');
        Route::apiResource('tasks', TaskController::class);

        // الإعلانات
        Route::apiResource('announcements', AnnouncementController::class);
    });
});

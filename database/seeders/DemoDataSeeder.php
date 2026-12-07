<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@company.test')->first();

        Announcement::firstOrCreate(
            ['title' => 'أهلاً بكم في نظام إدارة الموظفين'],
            [
                'body' => 'تم إطلاق النظام الجديد. سجّل حضورك يومياً من صفحة الحضور، وقدّم طلبات الإجازة من صفحة الإجازات.',
                'audience' => 'all',
                'created_by' => $admin?->id ?? 1,
                'published_at' => now(),
                'is_pinned' => true,
            ]
        );

        $project = Project::firstOrCreate(
            ['code' => 'PRJ-DEMO'],
            [
                'name' => 'مشروع تطوير النظام الداخلي',
                'description' => 'مشروع تجريبي لمتابعة المهام.',
                'manager_id' => $admin?->id ?? 1,
                'status' => 'active',
                'start_date' => now()->subMonth()->toDateString(),
            ]
        );

        $employees = Employee::take(5)->get();
        $project->employees()->syncWithoutDetaching($employees->pluck('id')->toArray());

        foreach ($employees as $i => $employee) {
            Task::firstOrCreate(
                ['title' => 'مهمة تجريبية '.($i + 1), 'assigned_to' => $employee->id],
                [
                    'project_id' => $project->id,
                    'description' => 'مهمة تجريبية من بيانات البدء.',
                    'created_by' => $admin?->id ?? 1,
                    'status' => $i === 0 ? 'done' : 'in_progress',
                    'priority' => 'medium',
                    'due_date' => now()->addDays(7)->toDateString(),
                ]
            );

            Attendance::firstOrCreate(
                ['employee_id' => $employee->id, 'date' => today()->toDateString()],
                ['check_in' => '08:55:00', 'status' => 'present', 'work_hours' => 8.0]
            );
        }
    }
}

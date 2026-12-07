<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', Role::ADMIN)->first();
        $hrRole = Role::where('name', Role::HR)->first();
        $managerRole = Role::where('name', Role::MANAGER)->first();
        $employeeRole = Role::where('name', Role::EMPLOYEE)->first();

        // دي حسابات تجريبية بس — لازم تتغير قبل ما يطلع لايف

        // المدير العام
        $admin = User::firstOrCreate(
            ['email' => 'admin@company.test'],
            ['name' => 'مدير النظام', 'password' => Hash::make('password'), 'phone' => '01000000001']
        );
        $admin->roles()->syncWithoutDetaching([$adminRole->id]);

        // موظف موارد بشرية
        $hr = User::firstOrCreate(
            ['email' => 'hr@company.test'],
            ['name' => 'أحمد الموارد البشرية', 'password' => Hash::make('password'), 'phone' => '01000000002']
        );
        $hr->roles()->syncWithoutDetaching([$hrRole->id]);

        // مدير قسم تكنولوجيا المعلومات
        $manager = User::firstOrCreate(
            ['email' => 'manager@company.test'],
            ['name' => 'سارة مديرة تقنية المعلومات', 'password' => Hash::make('password'), 'phone' => '01000000003']
        );
        $manager->roles()->syncWithoutDetaching([$managerRole->id]);

        $it = Department::where('code', 'IT')->first();
        $hrDept = Department::where('code', 'HR')->first();

        if ($it) {
            $it->update(['manager_id' => $manager->id]);
        }

        // ملفات موظفين للمستخدمين التجريبيين
        $this->makeEmployee($hr, $hrDept, 'مدير موارد بشرية', 25000);
        $this->makeEmployee($manager, $it, 'مدير تقنية معلومات', 30000);

        // موظف عادي
        $empUser = User::firstOrCreate(
            ['email' => 'employee@company.test'],
            ['name' => 'محمد موظف', 'password' => Hash::make('password'), 'phone' => '01000000004']
        );
        $empUser->roles()->syncWithoutDetaching([$employeeRole->id]);
        $this->makeEmployee($empUser, $it, 'مهندس برمجيات', 15000);

        // 12 موظف عشوائي
        Employee::factory()->count(12)->create();
    }

    private function makeEmployee(User $user, ?Department $department, string $positionTitle, float $salary): void
    {
        if (! $department || $user->employee) {
            return;
        }

        $position = Position::firstOrCreate(
            ['title' => $positionTitle, 'department_id' => $department->id],
            ['level' => 'senior', 'base_salary' => $salary]
        );

        Employee::firstOrCreate(
            ['user_id' => $user->id],
            [
                'employee_code' => 'EMP-'.strtoupper(substr(md5($user->email), 0, 6)),
                'department_id' => $department->id,
                'position_id' => $position->id,
                'hire_date' => now()->subYear()->toDateString(),
                'salary' => $salary,
                'employment_type' => 'full_time',
                'status' => 'active',
            ]
        );
    }
}

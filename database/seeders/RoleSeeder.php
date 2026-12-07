<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => Role::ADMIN, 'display_name' => 'مدير النظام', 'description' => 'صلاحيات كاملة على كل النظام'],
            ['name' => Role::HR, 'display_name' => 'موارد بشرية', 'description' => 'إدارة الموظفين والإجازات والرواتب'],
            ['name' => Role::MANAGER, 'display_name' => 'مدير قسم', 'description' => 'إدارة موظفي قسمه واعتماد إجازاتهم'],
            ['name' => Role::EMPLOYEE, 'display_name' => 'موظف', 'description' => 'عرض بياناته وطلب إجازات وتسجيل حضور'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role['name']], $role);
        }
    }
}

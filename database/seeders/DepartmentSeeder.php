<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'الموارد البشرية', 'code' => 'HR'],
            ['name' => 'تكنولوجيا المعلومات', 'code' => 'IT'],
            ['name' => 'المبيعات', 'code' => 'SALES'],
            ['name' => 'التسويق', 'code' => 'MKT'],
            ['name' => 'المالية', 'code' => 'FIN'],
            ['name' => 'العمليات', 'code' => 'OPS'],
        ];

        foreach ($departments as $dept) {
            Department::firstOrCreate(['code' => $dept['code']], $dept);
        }
    }
}

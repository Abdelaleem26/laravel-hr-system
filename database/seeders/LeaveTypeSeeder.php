<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'إجازة سنوية', 'code' => 'ANNUAL', 'days_per_year' => 21, 'description' => 'الإجازة السنوية المدفوعة', 'is_paid' => true],
            ['name' => 'إجازة مرضية', 'code' => 'SICK', 'days_per_year' => 15, 'description' => 'إجازة مرضية بتقرير طبي', 'is_paid' => true],
            ['name' => 'إجازة طارئة', 'code' => 'EMERGENCY', 'days_per_year' => 5, 'description' => 'ظروف طارئة', 'is_paid' => true],
            ['name' => 'إجازة بدون أجر', 'code' => 'UNPAID', 'days_per_year' => 30, 'description' => 'إجازة بدون أجر', 'is_paid' => false],
            ['name' => 'إجازة وضع', 'code' => 'MATERNITY', 'days_per_year' => 90, 'description' => 'إجازة وضع للموظفات', 'is_paid' => true],
        ];

        foreach ($types as $type) {
            LeaveType::firstOrCreate(['code' => $type['code']], $type);
        }
    }
}

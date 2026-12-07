<?php

namespace Tests\Unit;

use App\Models\LeaveRequest;
use App\Models\Payroll;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class PayrollTest extends TestCase
{
    public function test_net_salary_calculation(): void
    {
        // أساسي 10000 + بدلات 1000 + إضافي 500 + مكافأة 0 - خصومات 800 = 10700
        $this->assertSame(10700.0, Payroll::calculateNet(10000, 1000, 800, 500, 0));
    }

    public function test_net_salary_with_all_components(): void
    {
        $this->assertSame(12500.0, Payroll::calculateNet(10000, 2000, 500, 500, 500));
    }

    public function test_leave_days_exclude_weekends(): void
    {
        // الاثنين 2026-12-21 إلى الجمعة 2026-12-25 = 5 أيام عمل (الجمعة والسبت مش محسوبين)
        $days = LeaveRequest::calculateDays(Carbon::parse('2026-12-21'), Carbon::parse('2026-12-25'));

        $this->assertSame(5, $days);
    }
}

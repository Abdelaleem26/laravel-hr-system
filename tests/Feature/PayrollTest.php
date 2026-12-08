<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $role = Role::factory()->create(['name' => 'admin']);
        $user = User::factory()->create();
        $user->roles()->attach($role);

        return $user;
    }

    public function test_store_payroll_calculates_insurance_deduction(): void
    {
        // أساسي 10000 + بدلات 1000 - خصومات 500 - تأمينات 1100 (11%) = صافي 9400
        $employee = Employee::factory()->create(['salary' => 10000, 'insurance_rate' => 11.0]);

        $response = $this->actingAs($this->admin(), 'sanctum')
            ->postJson('/api/v1/payrolls', [
                'employee_id' => $employee->id,
                'salary_month' => '2026-12-01',
                'base_salary' => 10000,
                'allowances' => 1000,
                'deductions' => 500,
                'overtime_pay' => 0,
                'bonus' => 0,
            ]);

        $response->assertCreated()
            ->assertJsonPath('payroll.insurance_deduction', 1100)
            ->assertJsonPath('payroll.net_salary', 9400);
    }

    public function test_store_payroll_uses_employee_custom_insurance_rate(): void
    {
        // نسبة 5% على أساسي 20000 = تأمينات 1000، والصافي 20000 - 1000 = 19000
        $employee = Employee::factory()->create(['salary' => 20000, 'insurance_rate' => 5.0]);

        $response = $this->actingAs($this->admin(), 'sanctum')
            ->postJson('/api/v1/payrolls', [
                'employee_id' => $employee->id,
                'salary_month' => '2026-12-01',
                'base_salary' => 20000,
            ]);

        $response->assertCreated()
            ->assertJsonPath('payroll.insurance_deduction', 1000)
            ->assertJsonPath('payroll.net_salary', 19000);
    }

    public function test_generate_month_creates_payrolls_with_insurance(): void
    {
        Employee::factory()->create(['salary' => 10000, 'insurance_rate' => 11.0, 'status' => 'active']);
        Employee::factory()->create(['salary' => 20000, 'insurance_rate' => 5.0, 'status' => 'active']);

        $response = $this->actingAs($this->admin(), 'sanctum')
            ->postJson('/api/v1/payrolls/generate-month', ['salary_month' => '2026-12']);

        $response->assertCreated()->assertJsonPath('created_count', 2);

        $this->assertDatabaseHas('payrolls', ['salary_month' => '2026-12-01 00:00:00', 'insurance_deduction' => 1100, 'net_salary' => 8900]);
        $this->assertDatabaseHas('payrolls', ['salary_month' => '2026-12-01 00:00:00', 'insurance_deduction' => 1000, 'net_salary' => 19000]);
    }

    public function test_mark_paid_marks_payroll_as_paid(): void
    {
        $payroll = Payroll::factory()->create(['status' => 'draft']);

        $response = $this->actingAs($this->admin(), 'sanctum')
            ->postJson("/api/v1/payrolls/{$payroll->id}/mark-paid");

        $response->assertOk()->assertJsonPath('payroll.status', 'paid');
        $this->assertDatabaseHas('payrolls', ['id' => $payroll->id, 'status' => 'paid']);
        $this->assertNotNull($payroll->fresh()->paid_at);
    }

    public function test_net_salary_calculation_includes_insurance(): void
    {
        $this->assertSame(9400.0, Payroll::calculateNet(10000, 1000, 500, 0, 0, 1100));
        $this->assertSame(1100.0, Payroll::insuranceFor(10000, 11.0));
        $this->assertSame(1000.0, Payroll::insuranceFor(20000, 5.0));
    }
}

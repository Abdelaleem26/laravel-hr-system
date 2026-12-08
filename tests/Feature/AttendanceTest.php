<?php

namespace Tests\Feature;

use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow(null);
        parent::tearDown();
    }

    public function test_employee_can_check_in_on_time(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-08 08:30:00'));

        $employee = Employee::factory()->create();

        $response = $this->actingAs($employee->user, 'sanctum')
            ->postJson('/api/v1/attendance/check', ['type' => 'check_in']);

        $response->assertOk()->assertJsonPath('attendance.status', 'present');
        $this->assertDatabaseHas('attendances', [
            'employee_id' => $employee->id,
            'check_in' => '08:30:00',
            'late_minutes' => 0,
        ]);
    }

    public function test_check_in_after_nine_is_late(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-08 09:30:00'));

        $employee = Employee::factory()->create();

        $response = $this->actingAs($employee->user, 'sanctum')
            ->postJson('/api/v1/attendance/check', ['type' => 'check_in']);

        $response->assertOk()->assertJsonPath('attendance.status', 'late');
        $this->assertDatabaseHas('attendances', [
            'employee_id' => $employee->id,
            'late_minutes' => 30,
        ]);
    }

    public function test_duplicate_check_in_is_rejected(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-08 08:30:00'));

        $employee = Employee::factory()->create();

        $this->actingAs($employee->user, 'sanctum')
            ->postJson('/api/v1/attendance/check', ['type' => 'check_in'])
            ->assertOk();

        $this->actingAs($employee->user, 'sanctum')
            ->postJson('/api/v1/attendance/check', ['type' => 'check_in'])
            ->assertStatus(422);
    }

    public function test_employee_can_check_out_after_check_in(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-08 08:30:00'));
        $employee = Employee::factory()->create();

        $this->actingAs($employee->user, 'sanctum')
            ->postJson('/api/v1/attendance/check', ['type' => 'check_in'])
            ->assertOk();

        Carbon::setTestNow(Carbon::parse('2026-12-08 17:00:00'));

        $response = $this->actingAs($employee->user, 'sanctum')
            ->postJson('/api/v1/attendance/check', ['type' => 'check_out']);

        $response->assertOk()->assertJsonPath('attendance.check_out', '17:00:00');
        $this->assertDatabaseHas('attendances', [
            'employee_id' => $employee->id,
            'work_hours' => 8.5,
        ]);
    }

    public function test_check_out_without_check_in_is_rejected(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-08 17:00:00'));

        $employee = Employee::factory()->create();

        $this->actingAs($employee->user, 'sanctum')
            ->postJson('/api/v1/attendance/check', ['type' => 'check_out'])
            ->assertStatus(422);
    }
}

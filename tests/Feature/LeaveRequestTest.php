<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_submit_leave_request(): void
    {
        $employee = Employee::factory()->create();
        $type = LeaveType::factory()->create(['days_per_year' => 21]);

        $response = $this->actingAs($employee->user, 'sanctum')
            ->postJson('/api/v1/leave-requests', [
                'leave_type_id' => $type->id,
                'start_date' => now()->addDays(2)->toDateString(),
                'end_date' => now()->addDays(4)->toDateString(),
                'reason' => 'إجازة عائلية',
            ]);

        $response->assertCreated()->assertJsonPath('leave_request.status', 'pending');
    }

    public function test_hr_can_approve_leave_request(): void
    {
        $hrRole = Role::factory()->create(['name' => 'hr']);
        $hr = User::factory()->create();
        $hr->roles()->attach($hrRole);

        $leave = LeaveRequest::factory()->create(['status' => 'pending']);

        $response = $this->actingAs($hr, 'sanctum')
            ->postJson("/api/v1/leave-requests/{$leave->id}/decide", ['action' => 'approve']);

        $response->assertOk()->assertJsonPath('leave_request.status', 'approved');
        $this->assertDatabaseHas('leave_requests', ['id' => $leave->id, 'status' => 'approved']);
    }

    public function test_leave_request_rejects_when_balance_exceeded(): void
    {
        $employee = Employee::factory()->create();
        $type = LeaveType::factory()->create(['days_per_year' => 2]);

        $response = $this->actingAs($employee->user, 'sanctum')
            ->postJson('/api/v1/leave-requests', [
                'leave_type_id' => $type->id,
                'start_date' => now()->addDays(2)->toDateString(),
                'end_date' => now()->addDays(10)->toDateString(),
                'reason' => 'إجازة طويلة',
            ]);

        $response->assertStatus(422);
    }
}

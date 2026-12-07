<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $role = Role::factory()->create(['name' => 'admin']);
        $user = User::factory()->create();
        $user->roles()->attach($role);

        return $user;
    }

    public function test_admin_can_list_employees(): void
    {
        Employee::factory()->count(3)->create();

        $this->actingAs($this->admin(), 'sanctum')
            ->getJson('/api/v1/employees')
            ->assertOk()
            ->assertJsonStructure(['data', 'links', 'meta']);
    }

    public function test_admin_can_create_employee(): void
    {
        $department = Department::factory()->create();
        $position = Position::factory()->create(['department_id' => $department->id]);

        $response = $this->actingAs($this->admin(), 'sanctum')
            ->postJson('/api/v1/employees', [
                'name' => 'موظف جديد',
                'email' => 'new@company.test',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'employee',
                'department_id' => $department->id,
                'position_id' => $position->id,
                'hire_date' => now()->toDateString(),
                'salary' => 12000,
                'employment_type' => 'full_time',
            ]);

        $response->assertCreated();
        $this->assertDatabaseHas('employees', ['employee_code' => $response->json('employee.employee_code')]);
    }

    public function test_employee_cannot_create_employee(): void
    {
        $role = Role::factory()->create(['name' => 'employee']);
        $user = User::factory()->create();
        $user->roles()->attach($role);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/employees', [])
            ->assertForbidden();
    }
}

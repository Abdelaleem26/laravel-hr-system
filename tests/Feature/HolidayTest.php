<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\HolidaySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HolidayTest extends TestCase
{
    use RefreshDatabase;

    public function test_holiday_is_excluded_from_leave_working_days(): void
    {
        // 2026-01-05 (اثنين) إلى 2026-01-08 (خميس) = 4 أيام عمل،
        // منها 2026-01-07 عطلة رسمية (عيد الميلاد) فالمحسوب 3 أيام
        $this->seed(HolidaySeeder::class);

        $days = LeaveRequest::calculateDays(
            Carbon::parse('2026-01-05'),
            Carbon::parse('2026-01-08'),
            Holiday::datesBetween(Carbon::parse('2026-01-05'), Carbon::parse('2026-01-08'))
        );

        $this->assertSame(3, $days);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow(null);
        parent::tearDown();
    }

    public function test_leave_request_over_a_holiday_counts_fewer_days(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-08 09:00:00'));

        // عطلة يوم الخميس 2026-12-10: إجازة أربعاء–جمعة (3 أيام عمل) تتحسب يومين بس
        Holiday::factory()->create(['date' => '2026-12-10', 'name' => 'عطلة رسمية']);

        $employee = Employee::factory()->create();
        $type = LeaveType::factory()->create(['days_per_year' => 21]);

        $response = $this->actingAs($employee->user, 'sanctum')
            ->postJson('/api/v1/leave-requests', [
                'leave_type_id' => $type->id,
                'start_date' => '2026-12-09',
                'end_date' => '2026-12-11',
                'reason' => 'إجازة عائلية',
            ]);

        $response->assertCreated()->assertJsonPath('leave_request.total_days', 2);
    }

    public function test_holidays_endpoint_lists_seeded_holidays(): void
    {
        $this->seed(HolidaySeeder::class);

        $role = Role::factory()->create(['name' => 'admin']);
        $user = User::factory()->create();
        $user->roles()->attach($role);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/holidays?year=2026');

        $response->assertOk();
        $dates = collect($response->json('data'))->pluck('date')->all();
        $this->assertCount(6, $dates);
        $this->assertContains('2026-01-07', $dates);
        $this->assertContains('2026-05-01', $dates);
    }
}

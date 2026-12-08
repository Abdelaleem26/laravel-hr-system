<?php

namespace App\Models;

use App\Enums\LeaveStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'leave_type_id', 'start_date', 'end_date',
        'total_days', 'reason', 'status', 'approved_by',
        'approved_at', 'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'approved_at' => 'datetime',
            'status' => LeaveStatus::class,
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public static function calculateDays(Carbon $start, Carbon $end, array $holidayDates = []): int
    {
        // أيام عمل فقط (بدون عطلة نهاية الأسبوع وبدون العطلات الرسمية).
        // $holidayDates تواريخ بصيغة Y-m-d — الكنترولر بيجيبها من جدول holidays،
        // والدالة نفسها بتفضل شغالة من غير قاعدة بيانات لو اتبعتت فاضية.
        $holidays = array_flip($holidayDates);
        $days = 0;
        $cursor = $start->copy();
        while ($cursor->lte($end)) {
            if (! $cursor->isWeekend() && ! isset($holidays[$cursor->toDateString()])) {
                $days++;
            }
            $cursor->addDay();
        }

        return max($days, 1);
    }

    public function approve(User $approver): bool
    {
        return $this->update([
            'status' => LeaveStatus::Approved,
            'approved_by' => $approver->id,
            'approved_at' => now(),
            'rejection_reason' => null,
        ]);
    }

    public function reject(User $approver, ?string $reason = null): bool
    {
        return $this->update([
            'status' => LeaveStatus::Rejected,
            'approved_by' => $approver->id,
            'approved_at' => now(),
            'rejection_reason' => $reason,
        ]);
    }
}

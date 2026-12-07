<?php

namespace App\Models;

use App\Enums\AttendanceStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'date', 'check_in', 'check_out',
        'status', 'work_hours', 'late_minutes', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'work_hours' => 'decimal:2',
            'status' => AttendanceStatus::class,
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /** حساب ساعات العمل من وقت الدخول والخروج */
    public function calculateWorkHours(): ?float
    {
        if (! $this->check_in || ! $this->check_out) {
            return null;
        }

        $in = strtotime($this->date->format('Y-m-d').' '.$this->check_in);
        $out = strtotime($this->date->format('Y-m-d').' '.$this->check_out);

        if ($out < $in) {
            return null;
        }

        return round(($out - $in) / 3600, 2);
    }
}

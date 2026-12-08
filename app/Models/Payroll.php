<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payroll extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'salary_month', 'base_salary', 'allowances',
        'deductions', 'insurance_deduction', 'overtime_pay', 'bonus', 'net_salary',
        'status', 'paid_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'salary_month' => 'date',
            'base_salary' => 'decimal:2',
            'allowances' => 'decimal:2',
            'deductions' => 'decimal:2',
            'insurance_deduction' => 'decimal:2',
            'overtime_pay' => 'decimal:2',
            'bonus' => 'decimal:2',
            'net_salary' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    // خصم التأمينات من الراتب الأساسي — النسبة الافتراضية 11% (حصة الموظف)
    public static function insuranceFor(float $base, ?float $rate = null): float
    {
        return round($base * ($rate ?? 11.0) / 100, 2);
    }

    public static function calculateNet(float $base, float $allowances, float $deductions, float $overtime, float $bonus, float $insurance = 0.0): float
    {
        return round($base + $allowances + $overtime + $bonus - $deductions - $insurance, 2);
    }

    public function markAsPaid(): bool
    {
        return $this->update(['status' => 'paid', 'paid_at' => now()]);
    }
}

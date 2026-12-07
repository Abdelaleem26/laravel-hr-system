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
        'deductions', 'overtime_pay', 'bonus', 'net_salary',
        'status', 'paid_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'salary_month' => 'date',
            'base_salary' => 'decimal:2',
            'allowances' => 'decimal:2',
            'deductions' => 'decimal:2',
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

    public static function calculateNet(float $base, float $allowances, float $deductions, float $overtime, float $bonus): float
    {
        return round($base + $allowances + $overtime + $bonus - $deductions, 2);
    }

    public function markAsPaid(): bool
    {
        return $this->update(['status' => 'paid', 'paid_at' => now()]);
    }
}

<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'date', 'is_recurring', 'description',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_recurring' => 'boolean',
        ];
    }

    // هل التاريخ ده عطلة رسمية؟
    public static function isHoliday(Carbon $date): bool
    {
        return static::whereDate('date', $date->toDateString())->exists();
    }

    // تواريخ العطلات بين تاريخين (بصيغة Y-m-d) — بنمررها لحساب أيام الإجازة
    public static function datesBetween(Carbon $start, Carbon $end): array
    {
        return static::whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->pluck('date')
            ->map(fn ($d) => $d->format('Y-m-d'))
            ->all();
    }
}

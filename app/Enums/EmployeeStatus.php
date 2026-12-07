<?php

namespace App\Enums;

enum EmployeeStatus: string
{
    case Active = 'active';
    case Probation = 'probation';
    case OnLeave = 'on_leave';
    case Terminated = 'terminated';
    case Resigned = 'resigned';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'نشط',
            self::Probation => 'تحت التجربة',
            self::OnLeave => 'في إجازة',
            self::Terminated => 'منتهي الخدمة',
            self::Resigned => 'مستقيل',
        };
    }
}

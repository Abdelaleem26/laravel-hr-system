<?php

namespace App\Enums;

enum TaskStatus: string
{
    case Todo = 'todo';
    case InProgress = 'in_progress';
    case Review = 'review';
    case Done = 'done';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Todo => 'لم تبدأ',
            self::InProgress => 'قيد التنفيذ',
            self::Review => 'قيد المراجعة',
            self::Done => 'منجزة',
            self::Cancelled => 'ملغاة',
        };
    }
}

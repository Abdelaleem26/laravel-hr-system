<?php

namespace App\Policies;

use App\Models\Attendance;
use App\Models\User;

class AttendancePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'hr', 'manager']);
    }

    public function view(User $user, Attendance $attendance): bool
    {
        if ($user->hasAnyRole(['admin', 'hr'])) {
            return true;
        }

        return $attendance->employee->user_id === $user->id;
    }
}

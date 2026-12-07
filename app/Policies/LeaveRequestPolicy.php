<?php

namespace App\Policies;

use App\Models\LeaveRequest;
use App\Models\User;

class LeaveRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'hr', 'manager', 'employee']);
    }

    public function view(User $user, LeaveRequest $leave): bool
    {
        if ($user->hasAnyRole(['admin', 'hr'])) {
            return true;
        }

        if ($user->hasRole('manager')) {
            return $leave->employee->department_id === $user->employee?->department_id;
        }

        return $leave->employee->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return (bool) $user->employee;
    }

    public function approve(User $user, LeaveRequest $leave): bool
    {
        if ($user->hasAnyRole(['admin', 'hr'])) {
            return true;
        }

        if ($user->hasRole('manager')) {
            return $leave->employee->manager_id === $user->employee?->id
                || $leave->employee->department_id === $user->employee?->department_id;
        }

        return false;
    }

    public function cancel(User $user, LeaveRequest $leave): bool
    {
        return $leave->employee->user_id === $user->id
            && $leave->status->value === 'pending';
    }
}

<?php

namespace App\Policies;

use App\Models\Payroll;
use App\Models\User;

class PayrollPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'hr']);
    }

    public function view(User $user, Payroll $payroll): bool
    {
        if ($user->hasAnyRole(['admin', 'hr'])) {
            return true;
        }

        return $payroll->employee->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'hr']);
    }

    public function update(User $user, Payroll $payroll): bool
    {
        return $user->hasAnyRole(['admin', 'hr']) && $payroll->status !== 'paid';
    }
}

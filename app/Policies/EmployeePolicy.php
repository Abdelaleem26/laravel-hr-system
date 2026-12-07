<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\User;

class EmployeePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'hr', 'manager']);
    }

    public function view(User $user, Employee $employee): bool
    {
        if ($user->hasAnyRole(['admin', 'hr'])) {
            return true;
        }

        if ($user->hasRole('manager')) {
            return $employee->department_id === $user->employee?->department_id
                || $employee->manager_id === $user->employee?->id;
        }

        return $user->employee?->id === $employee->id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'hr']);
    }

    public function update(User $user, Employee $employee): bool
    {
        if ($user->hasAnyRole(['admin', 'hr'])) {
            return true;
        }

        return $user->employee?->id === $employee->id;
    }

    public function delete(User $user, Employee $employee): bool
    {
        return $user->hasAnyRole(['admin', 'hr']);
    }

    public function updateSalary(User $user, Employee $employee): bool
    {
        return $user->hasAnyRole(['admin', 'hr']);
    }
}

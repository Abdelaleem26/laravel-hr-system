<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function view(User $user, Task $task): bool
    {
        if ($user->hasAnyRole(['admin', 'hr'])) {
            return true;
        }

        return $task->assigned_to === $user->employee?->id
            || $task->created_by === $user->id;
    }

    public function update(User $user, Task $task): bool
    {
        if ($user->hasAnyRole(['admin', 'hr'])) {
            return true;
        }

        return $task->assigned_to === $user->employee?->id
            || $task->created_by === $user->id;
    }

    public function assign(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'hr', 'manager']);
    }
}

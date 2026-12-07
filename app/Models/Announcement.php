<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'body', 'audience', 'department_id',
        'created_by', 'published_at', 'is_pinned',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_pinned' => 'boolean',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopeVisibleFor($query, User $user)
    {
        $employee = $user->employee;

        return $query->where(function ($q) use ($user, $employee) {
            $q->where('audience', 'all')
                ->orWhere(function ($q2) use ($user) {
                    $q2->where('audience', 'employees')
                        ->where('created_by', '!=', $user->id);
                });

            if ($employee) {
                $q->orWhere(function ($q3) use ($employee) {
                    $q3->where('audience', 'departments')
                        ->where('department_id', $employee->department_id);
                });
            }
        });
    }
}

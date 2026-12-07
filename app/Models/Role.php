<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'display_name', 'description'];

    public const ADMIN = 'admin';
    public const HR = 'hr';
    public const MANAGER = 'manager';
    public const EMPLOYEE = 'employee';

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
}

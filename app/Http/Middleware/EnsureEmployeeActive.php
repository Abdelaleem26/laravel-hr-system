<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** يمنع الموظف الموقوف/المنتهي من استخدام الـ API */
class EnsureEmployeeActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->employee && in_array($user->employee->status->value, ['terminated', 'resigned'], true)) {
            return response()->json(['message' => 'حسابك موقوف، تواصل مع الموارد البشرية.'], 403);
        }

        if ($user && ! $user->is_active) {
            return response()->json(['message' => 'حسابك غير مفعّل.'], 403);
        }

        return $next($request);
    }
}

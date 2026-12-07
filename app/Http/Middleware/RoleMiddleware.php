<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// middleware بسيط للأدوار — بدل ما ننزل spatie، عملتها بإيدي.
// الاستخدام: ->middleware('role:admin,hr')
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'غير مصرح، سجّل الدخول أولاً.'], 401);
        }

        if (! $user->hasAnyRole($roles)) {
            return response()->json(['message' => 'ليس لديك صلاحية الوصول لهذا المورد.'], 403);
        }

        return $next($request);
    }
}

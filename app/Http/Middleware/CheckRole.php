<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Enums\UserRole;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user || !$user->role instanceof UserRole) {
            abort(403);
        }

        $allowedRoles = [];
        foreach ($roles as $roleParam) {
            foreach (preg_split('/[|,]/', $roleParam) as $roleName) {
                $roleName = trim($roleName);
                if ($roleName !== '') {
                    $allowedRoles[] = $roleName;
                }
            }
        }

        $userRole = $user->role;

        $hasAccess = collect($allowedRoles)->contains(function (string $role) use ($userRole) {
            return $userRole->name === $role || (string) $userRole->value === $role;
        });

        if (!$hasAccess) {
            abort(403);
        }
        
        return $next($request);
    }
}

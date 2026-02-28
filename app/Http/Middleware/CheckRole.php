<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $userRole = auth()->user()->role;
        
        foreach ($roles as $role) {
            if ($userRole === UserRole::from($role)) {
                return $next($request);
            }
        }

        abort(403, 'Unauthorized access.');
    }
}

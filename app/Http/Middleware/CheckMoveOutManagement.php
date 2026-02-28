<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMoveOutManagement
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->canManageMoveOuts()) {
            abort(403, 'You do not have permission to manage move-out requests.');
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!auth()->check()) {
            abort(403, 'Anda tidak punya akses');
        }

        $user = auth()->user();

        // cek relasi role & nama role
        if (!$user->role || $user->role->name !== $role) {
            abort(403, 'Anda tidak punya akses');
        }

        return $next($request);
    }
}

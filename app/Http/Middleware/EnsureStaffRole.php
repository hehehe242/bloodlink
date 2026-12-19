<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureStaffRole
{
    public function handle(Request $request, Closure $next)
    {
        $role = $request->user()?->role;

        if ($role === 'client') {
            return redirect('/user/dashboard');
        }

        if (!in_array($role, ['admin', 'hospital'], true)) {
            abort(403, 'UNAUTHORIZED: Staff access required.');
        }

        return $next($request);
    }
}
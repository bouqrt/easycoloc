<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DemoAccess
{
    public function handle(Request $request, Closure $next)
    {
        if (config('easy.demo')) {
            abort_unless(config('database.default') === 'demo', 503);
            abort_unless($request->isMethodSafe() || $request->routeIs('demo', 'logout'), 403);
            if ($request->routeIs('login', 'register', 'password.*', 'verification.*', 'expenses.create', 'colocations.create')) {
                return redirect('/');
            }
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAccountStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && !$request->user()->is_active) {
            if (!$request->routeIs('deactivated') &&
                !$request->routeIs('logout') &&
                !$request->routeIs('admin.logout')) {
                return redirect()->route('deactivated');
            }
        }

        return $next($request);
    }
}

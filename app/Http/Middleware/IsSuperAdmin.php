<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsSuperAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
  public function handle($request, Closure $next)
{
    $admin = auth('admin')->user();

    if (!$admin) {
        return response()->json([
            'message' => 'guduk admin kon lee'
        ], 403);
    }

    return $next($request);
}
}

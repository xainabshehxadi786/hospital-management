<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    // Sirf admin role wala user aagy ja sakta hai, baqi ko 403 milta hai
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || !$request->user()->hasRole('admin')) {
            abort(403, 'Access denied. Admin only.');
        }

        return $next($request);
    }
}
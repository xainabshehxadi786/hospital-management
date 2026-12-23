<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DoctorMiddleware
{
    // Sirf doctor role wala user aagy ja sakta hai
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || !$request->user()->hasRole('doctor')) {
            abort(403, 'Access denied. Doctors only.');
        }

        return $next($request);
    }
}
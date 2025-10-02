<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OrganiserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() || !Auth::user()->isOrganiser()) {
            return redirect()->route('home')->with('error', 'Access denied. Organiser privileges required.');
        }

        return $next($request);
    }
}

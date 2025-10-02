<?php
// app/Http/Middleware/AttendeeMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AttendeeMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() || !Auth::user()->isAttendee()) {
            return redirect()->route('home')->with('error', 'Access denied. Attendee privileges required.');
        }

        return $next($request);
    }
}
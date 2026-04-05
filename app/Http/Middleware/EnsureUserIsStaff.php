<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsStaff
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
{
    // Check if user is logged in AND has the Staff role (1)
    if (auth()->check() && auth()->user()->role === 1) {
        return $next($request);
    }

    // If not staff, kick them to the home page or dashboard
    return redirect('/dashboard')->with('error', 'Access Denied: Staff Only.');
}
}

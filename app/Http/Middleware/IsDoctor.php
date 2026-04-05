<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsDoctor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next): Response
    {
        // Check if user is logged in AND has role 2
        if (auth()->check() && auth()->user()->role === 2) {
            return $next($request);
        }

        // If not a doctor, kick them back to the dashboard with an error
        return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
    }
}
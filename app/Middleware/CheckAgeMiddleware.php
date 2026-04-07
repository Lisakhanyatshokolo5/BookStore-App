<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAgeMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $age = $request->query('age');
        
        if (!$age || $age < 18) {
            return redirect('/')->with('error', 'Access denied. You must be 18 years or older to view this page.');
        }
        
        return $next($request);
    }
}
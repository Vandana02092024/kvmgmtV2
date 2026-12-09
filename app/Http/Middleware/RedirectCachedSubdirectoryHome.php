<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectCachedSubdirectoryHome
{
    public function handle(Request $request, Closure $next)
    {
        // The cached matcher trims the slash that separates a subdirectory
        // install's base URL from the root path.
        if (app()->routesAreCached()
            && ($request->isMethod('GET') || $request->isMethod('HEAD'))
            && $request->getBaseUrl() !== ''
            && $request->getPathInfo() === '/') {
            return redirect()->route('login');
        }

        return $next($request);
    }
}

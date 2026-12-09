<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Authenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {

        if (Auth::guard($guard)->guest()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response('Unauthorized.', 401);
            } else {
                return redirect()->guest('login');
            }
        }

        $session = $request->session();
        $user = Auth::guard($guard)->user();
        $globalSettings = in_array($user->role, ['Owner', 'Admin'], true)
            && $request->routeIs('company.*', 'user.*');
        if (!$globalSettings && !$request->routeIs('company.logo')
            && $request->segment(1) !== 'setlocation' && $session->has('location_id')) {
            $locationId = $session->get('location_id');
            $stillAssigned = $locationId && DB::table('user_locations')
                ->join('locations', 'locations.id', '=', 'user_locations.location')
                ->where('user_locations.user', $user->id)
                ->where('locations.id', $locationId)
                ->where('locations.status', '1')
                ->exists();

            if (!$stillAssigned) {
                $session->put('location_id', 0);
                $session->forget(['all_locations', 'locationName', 'locationCode', 'entityName', 'total_new_csr', 'all_new_csr_data']);

                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['message' => 'Your assigned locations changed. Reload the page to select a location.'], 409);
                }

                return redirect()->route('setlocation.index');
            }
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use App\Support\EmployeePresence;
use Closure;
use Illuminate\Http\Request;

class TrackEmployeePresence
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$request->routeIs('logout') && $user && in_array(strtolower(trim((string) $user->role)), ['employee', 'admin', 'administrator'], true)) {
            $session = (string) ($request->input('tab_session') ?: $request->session()->getId());
            app(EmployeePresence::class)->update((int) $user->id, $session, true);
        }

        return $next($request);
    }
}

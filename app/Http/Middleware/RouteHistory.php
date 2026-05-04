<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class RouteHistory
{
    /**
     * Store a small stack of recent visited pages in session.
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if ($request->method() !== 'GET' || $request->ajax() || $request->wantsJson()) {
            return $response;
        }

        // Avoid tracking the back route itself to prevent loops.
        if ($request->routeIs('back')) {
            return $response;
        }

        $current = $request->fullUrl();
        $history = collect(session('history', []));

        // Do not push duplicate consecutive entries
        if ($history->last() !== $current) {
            $history->push($current);
        }

        // Keep only the last 10 entries
        session(['history' => $history->take(-10)->values()->all()]);

        return $response;
    }
}

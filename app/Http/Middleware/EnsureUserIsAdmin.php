<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restricts access to routes to users holding the "admin" role.
 *
 * Registered as the "admin" middleware alias in bootstrap/app.php and used
 * to guard the event management (create / edit / delete) endpoints.
 */
class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            abort(403, 'Only administrators may manage events.');
        }

        return $next($request);
    }
}

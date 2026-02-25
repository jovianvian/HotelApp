<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (! $request->user()) {
            return redirect('login');
        }

        if (! $request->user()->role) {
             abort(403, 'Unauthorized action. No role assigned.');
        }

        // Super Admin or Wildcard Permission bypass
        if ($request->user()->role->nama_level === 'Super Admin' || $request->user()->hasPermission('*')) {
            return $next($request);
        }

        // Check if user's role is in the allowed roles list
        // roles passed as arguments e.g. 'admin', 'super_admin'
        if (in_array($request->user()->role->nama_level, $roles)) {
            return $next($request);
        }

        abort(403, 'Unauthorized action. Role not allowed.');
    }
}

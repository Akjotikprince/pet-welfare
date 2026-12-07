<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * AdminMiddleware
 *
 * Protects all `/admin/*` routes by checking two conditions:
 * 1. The visitor must be logged in (`$request->user()` is not null).
 * 2. The logged-in user must have `role === 'admin'`.
 * Otherwise, the request is redirected away with an error flash message.
 */
class AdminMiddleware
{
    /**
     * Handle an incoming HTTP request before it reaches an Admin controller.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Step 1: Redirect unauthenticated visitors to the login page.
        if (! $request->user()) {
            return redirect()->route('login')->with('error_message', 'Access Denied: Admin privileges required.');
        }

        // Step 2: Block non-admin users (user, volunteer, vet) and send them to their dashboard.
        if ($request->user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error_message', 'Access Denied: Admin privileges required.');
        }

        // Step 3: User is a verified admin; continue to the requested controller action.
        return $next($request);
    }
}

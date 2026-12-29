<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!$request->user()) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Unauthenticated.',
                ], 401);
            }

            return redirect()->route('login');
        }

        if (!in_array($request->user()->role, $roles)) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'You are not authorized to access this resource.',
                ], 403);
            }

            abort(403, 'You are not authorized to access this page.');
        }

        return $next($request);
    }
}

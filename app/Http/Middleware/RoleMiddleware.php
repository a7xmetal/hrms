<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    // The `...$roles` (splat operator) allows passing multiple roles
    // to the middleware as separate arguments. Laravel collects them
    // into an array. For example:
    //
    // Route::get('/admin', fn() => 'Admin')->middleware('role:admin,editor');
    //
    // In this case, $roles will be: ['admin', 'editor']
    //
    // This lets us check if the user has any of the required roles dynamically.
    {
        $user = $request->user(); //This retrieves the currently authenticated user from the request. //If the user is not logged in, $user will be null.

        if (!$user || !$user->hasAnyRole($roles)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        // !$user → the user is not logged in.

        // !$user->hasAnyRole($roles) → the user does not have any of the roles in the $roles array
        return $next($request);
    }
}

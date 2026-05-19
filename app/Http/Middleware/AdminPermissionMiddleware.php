<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminPermissionMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = auth('admin')->user();

        if (!$user) {
            return redirect()->route('admin.loginform')->with('error', 'Please login to continue.');
        }

        if (!$user->hasPermission($permission)) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Unauthorized access.'], 403);
            }
            return response()->view('admin.errors.403', ['module' => $permission], 403);
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureModulePermission
{
    /**
     * Handle an incoming request.
     *
     * @param  string  $permission  The slug of the permission (e.g. manage_blog, manage_tours, manage_testimonials)
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('admin.login');
        }

        // Super Admin bypasses check, regular Admin must have permission
        if (!$user->hasPermission($permission)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Access denied for this module.'], 403);
            }
            abort(403, "Unauthorized action. You do not have permission to access this module ({$permission}).");
        }

        return $next($request);
    }
}

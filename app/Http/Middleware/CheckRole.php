<?php
class CheckRole
{
    public function handle($request, $next, string ...$roles)
    {
        if (!auth()->check()) return redirect()->route('login');

        $userRole = auth()->user()->role?->slug;

        if (!in_array($userRole, $roles) && !in_array('admin', [$userRole])) {
            abort(403, 'Access denied. Insufficient permissions.');
        }

        return $next($request);
    }
}

// Register in bootstrap/app.php (Laravel 11+):
// ->withMiddleware(function (Middleware $middleware) {
//     $middleware->alias([
//         'check.active' => CheckActiveUser::class,
//         'role'         => CheckRole::class,
//     ]);
// })

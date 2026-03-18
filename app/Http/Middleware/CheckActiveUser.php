<?php
// ============================================================
namespace App\Http\Middleware;

class CheckActiveUser
{
    public function handle($request, $next)
    {
        if (auth()->check() && !auth()->user()->is_active) {
            auth()->logout();
            return redirect()->route('login')->withErrors(['email' => 'Your account has been disabled.']);
        }
        return $next($request);
    }
}

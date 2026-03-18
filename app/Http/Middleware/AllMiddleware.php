<?php
// ═══════════════════════════════════════════════════════
// app/Http/Middleware/CheckActiveUser.php
// ═══════════════════════════════════════════════════════
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckActiveUser
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && ! auth()->user()->is_active) {
            auth()->logout();
            $request->session()->invalidate();
            return redirect()->route('login')
                ->withErrors(['email' => 'Your account has been suspended. Contact the administrator.']);
        }
        return $next($request);
    }
}

// ═══════════════════════════════════════════════════════
// app/Http/Middleware/CheckRole.php
// ═══════════════════════════════════════════════════════
class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $userRole = auth()->user()->role?->slug;

        // admin always passes
        if ($userRole === 'admin') {
            return $next($request);
        }

        if (! in_array($userRole, $roles)) {
            abort(403, 'You do not have permission to access this page.');
        }

        return $next($request);
    }
}

// ═══════════════════════════════════════════════════════
// app/Http/Middleware/CheckPermission.php
// ═══════════════════════════════════════════════════════
class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permission)
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        if (! auth()->user()->hasPermission($permission)) {
            abort(403, "Missing permission: {$permission}");
        }

        return $next($request);
    }
}

// ═══════════════════════════════════════════════════════
// app/Http/Middleware/ShareSettingsToViews.php
// ═══════════════════════════════════════════════════════
class ShareSettingsToViews
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) {
            $settings = \App\Models\Setting::all()->keyBy('key');
            \Illuminate\Support\Facades\View::share('appSettings', $settings);
        }
        return $next($request);
    }
}

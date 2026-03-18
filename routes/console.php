<?php

use Illuminate\Support\Facades\Schedule;
use App\Models\{Product, Setting};

/*
|--------------------------------------------------------------------------
| Console Routes / Scheduled Tasks
|--------------------------------------------------------------------------
| Run scheduler:  php artisan schedule:run   (add to crontab)
| Crontab entry:  * * * * * php /path/to/artisan schedule:run >> /dev/null 2>&1
*/

/* ── Daily low-stock email alert at 9:00 AM ── */
Schedule::call(function () {
    $lowStock = Product::lowStock()->active()->with('category')->get();
    if ($lowStock->count() > 0) {
        $email = Setting::get('company_email');
        if ($email) {
            \Illuminate\Support\Facades\Mail::to($email)
                ->send(new \App\Mail\LowStockAlert($lowStock));
        }
    }
})->dailyAt('09:00')->name('low-stock-alert')->withoutOverlapping();

/* ── Clear expired sessions daily ── */
Schedule::command('session:gc')->daily();

/* ── Prune old audit logs (keep 90 days) ── */
Schedule::call(function () {
    \App\Models\AuditLog::where('created_at', '<', now()->subDays(90))->delete();
})->weekly()->sundays()->at('02:00')->name('prune-audit-logs');

/* ── Optional: DB backup daily at 2 AM ── */
// Schedule::command('backup:run')->dailyAt('02:00')->name('db-backup');

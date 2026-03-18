<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ShareSettingsToViews
{
    public function handle(Request $request, Closure $next)
    {
        if (! app()->runningInConsole()) {
            try {
                // ✅ Correct — load all settings as key=>value array
                $rows = \App\Models\Setting::all()->pluck('value', 'key')->toArray();

                $appSettings = [
                    'company_name'   => $rows['company_name']   ?? config('app.name'),
                    'company_logo'   => $rows['company_logo']   ?? null,
                    'currency'       => $rows['currency_symbol'] ?? '₹',
                    'invoice_prefix' => $rows['invoice_prefix'] ?? 'INV',
                    'company_gst'    => $rows['company_gst']    ?? '',
                    'company_phone'  => $rows['company_phone']  ?? '',
                    'company_email'  => $rows['company_email']  ?? '',
                    'company_address'=> $rows['company_address'] ?? '',
                ];

                \Illuminate\Support\Facades\View::share('appSettings', $appSettings);

            } catch (\Exception $e) {
                \Illuminate\Support\Facades\View::share('appSettings', [
                    'company_name'   => config('app.name'),
                    'company_logo'   => null,
                    'currency'       => '₹',
                    'invoice_prefix' => 'INV',
                    'company_gst'    => '',
                    'company_phone'  => '',
                    'company_email'  => '',
                    'company_address'=> '',
                ]);
            }
        }

        return $next($request);
    }
}

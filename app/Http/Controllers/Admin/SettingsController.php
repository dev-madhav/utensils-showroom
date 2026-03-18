<?php

// ============================================================
// UTENSILS SHOWROOM — ALL CONTROLLERS
// Namespace: App\Http\Controllers\Admin
// ============================================================

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{
    Product, Category, Brand, Supplier, Customer,
    Purchase, PurchaseItem, Sale, SaleItem,
    StockMovement, User, Role, Setting, AuditLog
};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage, Hash, Log};
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->keyBy('key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $fields = [
            'company_name', 'company_email', 'company_phone',
            'company_address', 'company_gst', 'company_pan',
            'invoice_prefix', 'currency_symbol', 'tax_type',
            'low_stock_threshold', 'enable_barcode', 'backup_frequency',
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                Setting::set($field, $request->$field, 'company');
            }
        }

        if ($request->hasFile('company_logo')) {
            $path = $request->file('company_logo')->store('settings', 'public');
            Setting::set('company_logo', $path, 'company');
        }

        return back()->with('success', 'Settings saved!');
    }
}

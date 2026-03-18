<?php

// =========================================================
// app/Services/InvoiceService.php
// =========================================================
namespace App\Services;

use App\Models\{Sale, Purchase, Setting};
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceService
{
    public function salePdf(Sale $sale): \Illuminate\Http\Response
    {
        $sale->load(['customer', 'items.product', 'createdBy']);
        $settings = Setting::where('group', 'company')->pluck('value', 'key');

        return Pdf::loadView('admin.sales.invoice-pdf', compact('sale', 'settings'))
            ->setPaper('A4', 'portrait')
            ->setOption('defaultFont', 'dejavu sans')
            ->stream("Invoice-{$sale->invoice_number}.pdf");
    }

    public function purchasePdf(Purchase $purchase): \Illuminate\Http\Response
    {
        $purchase->load(['supplier', 'items.product', 'createdBy']);
        $settings = Setting::where('group', 'company')->pluck('value', 'key');

        return Pdf::loadView('admin.purchases.invoice-pdf', compact('purchase', 'settings'))
            ->setPaper('A4', 'portrait')
            ->setOption('defaultFont', 'dejavu sans')
            ->download("Purchase-{$purchase->invoice_number}.pdf");
    }
}

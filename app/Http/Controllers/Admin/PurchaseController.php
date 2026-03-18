<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Purchase, PurchaseItem, Product, Supplier, AuditLog};
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PurchaseController extends Controller
{
    public function __construct(private StockService $stockService) {}

    public function index(Request $request)
    {
        $query = Purchase::with(['supplier', 'createdBy'])->latest('purchase_date');

        if ($s = $request->search) {
            $query->where('invoice_number', 'like', "%$s%")
                  ->orWhere('reference_number', 'like', "%$s%");
        }
        if ($request->supplier_id)    $query->where('supplier_id', $request->supplier_id);
        if ($request->payment_status) $query->where('payment_status', $request->payment_status);
        if ($request->status)         $query->where('status', $request->status);
        if ($request->from_date)      $query->whereDate('purchase_date', '>=', $request->from_date);
        if ($request->to_date)        $query->whereDate('purchase_date', '<=', $request->to_date);

        $purchases = $query->paginate(15)->withQueryString();
        $suppliers = Supplier::where('status', 'active')->orderBy('name')->get(['id', 'name']);

        return view('admin.purchases.index', compact('purchases', 'suppliers'));
    }

    public function create()
    {
        $suppliers = Supplier::where('status', 'active')->orderBy('name')->get();
        $products  = Product::with('category')->where('status', 'active')->orderBy('name')->get();
        return view('admin.purchases.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id'                => 'required|exists:suppliers,id',
            'purchase_date'              => 'required|date',
            'items'                      => 'required|array|min:1',
            'items.*.product_id'         => 'required|exists:products,id',
            'items.*.quantity'           => 'required|numeric|min:0.001',
            'items.*.purchase_price'     => 'required|numeric|min:0',
            'items.*.gst_percent'        => 'nullable|numeric|min:0',
            'items.*.discount_percent'   => 'nullable|numeric|min:0|max:100',
        ]);

        return DB::transaction(function () use ($request) {

            $items         = $request->items;
            $subtotal      = 0;
            $totalGst      = 0;
            $totalDiscount = 0;

            // Calculate totals for each item
            $processedItems = [];
            foreach ($items as $item) {
                $product     = Product::findOrFail($item['product_id']);
                $lineTotal   = $item['quantity'] * $item['purchase_price'];
                $discPct     = (float) ($item['discount_percent'] ?? 0);
                $discAmt     = round($lineTotal * $discPct / 100, 2);
                $gstPct      = (float) ($item['gst_percent'] ?? $product->gst_percent);
                $gstAmt      = round(($lineTotal - $discAmt) * $gstPct / 100, 2);
                $itemTotal   = round($lineTotal - $discAmt + $gstAmt, 2);

                $subtotal      += $lineTotal;
                $totalGst      += $gstAmt;
                $totalDiscount += $discAmt;

                $processedItems[] = [
                    'product_id'       => $product->id,
                    'quantity'         => $item['quantity'],
                    'unit'             => $product->unit,
                    'purchase_price'   => $item['purchase_price'],
                    'gst_percent'      => $gstPct,
                    'gst_amount'       => $gstAmt,
                    'discount_percent' => $discPct,
                    'discount_amount'  => $discAmt,
                    'subtotal'         => $lineTotal,
                    'total'            => $itemTotal,
                    '_product'         => $product,
                ];
            }

            $shipping   = (float) ($request->shipping_cost ?? 0);
            $grandTotal = round($subtotal + $totalGst - $totalDiscount + $shipping, 2);
            $paidAmt    = (float) ($request->paid_amount ?? 0);
            $dueAmt     = max(0, $grandTotal - $paidAmt);
            $payStatus  = $dueAmt <= 0 ? 'paid' : ($paidAmt > 0 ? 'partial' : 'unpaid');

            $purchase = Purchase::create([
                'invoice_number'   => Purchase::generateInvoiceNumber(),
                'supplier_id'      => $request->supplier_id,
                'created_by'       => auth()->id(),
                'purchase_date'    => $request->purchase_date,
                'due_date'         => $request->due_date,
                'subtotal'         => round($subtotal, 2),
                'total_gst'        => round($totalGst, 2),
                'total_discount'   => round($totalDiscount, 2),
                'shipping_cost'    => $shipping,
                'grand_total'      => $grandTotal,
                'paid_amount'      => $paidAmt,
                'due_amount'       => $dueAmt,
                'payment_status'   => $payStatus,
                'payment_method'   => $request->payment_method ?? 'cash',
                'status'           => 'received',
                'notes'            => $request->notes,
                'reference_number' => $request->reference_number,
            ]);

            foreach ($processedItems as $itemData) {
                $product = $itemData['_product'];
                unset($itemData['_product']);

                $purchase->items()->create($itemData);

                // ✅ correct method name
                $this->stockService->recordPurchaseStock(
                    $product,
                    $itemData['quantity'],
                    $itemData['purchase_price'],
                    $purchase
                );
            }

            AuditLog::log('purchase.created', $purchase);

            return redirect()->route('admin.purchases.show', $purchase)
                ->with('success', "Purchase {$purchase->invoice_number} created successfully!");
        });
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'items.product', 'createdBy']);
        return view('admin.purchases.show', compact('purchase'));
    }

    public function invoice(Purchase $purchase)
    {
        $purchase->load(['supplier', 'items.product', 'createdBy']);

        $settings = \App\Models\Setting::where('group', 'company')
            ->pluck('value', 'key');

        $pdf = Pdf::loadView('admin.purchases.invoice-pdf', compact('purchase', 'settings'))
            ->setPaper('A4', 'portrait');

        return $pdf->download("Purchase-{$purchase->invoice_number}.pdf");
    }

    public function addPayment(Request $request, Purchase $purchase)
    {
        $request->validate([
            'amount'         => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bank,cheque,upi,credit',
        ]);

        $newPaid = $purchase->paid_amount + $request->amount;
        $newDue  = max(0, $purchase->grand_total - $newPaid);
        $status  = $newDue <= 0 ? 'paid' : 'partial';

        $purchase->update([
            'paid_amount'    => $newPaid,
            'due_amount'     => $newDue,
            'payment_status' => $status,
            'payment_method' => $request->payment_method,
        ]);

        AuditLog::log('purchase.payment_added', $purchase);
        return back()->with('success', "Payment of ₹{$request->amount} recorded.");
    }
}

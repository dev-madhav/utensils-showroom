<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Sale, SaleItem, Product, Customer, AuditLog, Setting};
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class SaleController extends Controller
{
    public function __construct(private StockService $stockService) {}

    /* ── POS Screen ── */
    public function pos()
    {
        $customers = Customer::active()->orderBy('name')->get(['id', 'name', 'phone', 'gst_number']);
        return view('admin.sales.pos', compact('customers'));
    }

    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'createdBy'])->latest('sale_date');

        if ($s = $request->search) {
            $query->where('invoice_number', 'like', "%$s%");
        }
        if ($request->customer_id)    $query->where('customer_id', $request->customer_id);
        if ($request->payment_status) $query->where('payment_status', $request->payment_status);
        if ($request->status)         $query->where('status', $request->status);
        if ($request->from_date)      $query->whereDate('sale_date', '>=', $request->from_date);
        if ($request->to_date)        $query->whereDate('sale_date', '<=', $request->to_date);

        $sales     = $query->paginate(15)->withQueryString();
        $customers = Customer::active()->get(['id', 'name']);

        $totals = [
            'grand_total'    => Sale::completed()->sum('grand_total'),
            'total_gst'      => Sale::completed()->sum('total_gst'),
            'total_discount' => Sale::completed()->sum('total_discount'),
        ];

        return view('admin.sales.index', compact('sales', 'customers', 'totals'));
    }

    /* ── Create Sale (AJAX from POS) ── */
    public function store(Request $request)
    {
        $request->validate([
            'items'                    => 'required|array|min:1',
            'items.*.product_id'       => 'required|exists:products,id',
            'items.*.quantity'         => 'required|numeric|min:0.001',
            'items.*.selling_price'    => 'required|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'paid_amount'              => 'required|numeric|min:0',
            'payment_method'           => 'required|in:cash,card,upi,bank,credit,mixed',
        ]);

        return DB::transaction(function () use ($request) {
            $isInterstate = (bool) $request->is_interstate;
            $items        = [];
            $subtotal     = 0;
            $cgst = $sgst = $igst = 0;
            $totalDisc = 0;

            foreach ($request->items as $row) {
                $product  = Product::findOrFail($row['product_id']);

                // Stock check
                if ($product->stock_quantity < $row['quantity']) {
                    return response()->json([
                        'success' => false,
                        'message' => "Insufficient stock for \"{$product->name}\". Available: {$product->stock_quantity} {$product->unit}",
                    ], 422);
                }

                $qty         = (float) $row['quantity'];
                $price       = (float) $row['selling_price'];
                $gstPct      = (float) ($row['gst_percent'] ?? $product->gst_percent);
                $discPct     = (float) ($row['discount_percent'] ?? 0);
                $lineSubtotal = round($qty * $price, 2);
                $discAmt     = round($lineSubtotal * $discPct / 100, 2);
                $taxable     = $lineSubtotal - $discAmt;
                $gstAmt      = round($taxable * $gstPct / 100, 2);

                $cgstPct = $sgstPct = $igstPct = 0;
                if ($isInterstate) {
                    $igstPct = $gstPct;
                    $igst   += $gstAmt;
                } else {
                    $cgstPct = $sgstPct = $gstPct / 2;
                    $cgst   += round($gstAmt / 2, 2);
                    $sgst   += round($gstAmt / 2, 2);
                }

                $items[] = [
                    'product_id'       => $product->id,
                    'quantity'         => $qty,
                    'unit'             => $product->unit,
                    'selling_price'    => $price,
                    'cost_price'       => (float) $product->cost_price,
                    'gst_percent'      => $gstPct,
                    'cgst_percent'     => $cgstPct,
                    'sgst_percent'     => $sgstPct,
                    'igst_percent'     => $igstPct,
                    'gst_amount'       => $gstAmt,
                    'discount_percent' => $discPct,
                    'discount_amount'  => $discAmt,
                    'subtotal'         => $lineSubtotal,
                    'total'            => round($taxable + $gstAmt, 2),
                ];

                $subtotal  += $lineSubtotal;
                $totalDisc += $discAmt;
            }

            $totalGst   = round($cgst + $sgst + $igst, 2);
            $rawTotal   = $subtotal + $totalGst - $totalDisc;
            $roundOff   = round(round($rawTotal) - $rawTotal, 2);
            $grandTotal = round($rawTotal + $roundOff);
            $paid       = (float) $request->paid_amount;
            $change     = max(0, round($paid - $grandTotal, 2));
            $due        = max(0, round($grandTotal - $paid, 2));

            $sale = Sale::create([
                'invoice_number' => Sale::generateInvoiceNumber(),
                'customer_id'    => $request->customer_id ?: null,
                'created_by'     => auth()->id(),
                'sale_date'      => now(),
                'subtotal'       => round($subtotal, 2),
                'total_gst'      => $totalGst,
                'cgst'           => round($cgst, 2),
                'sgst'           => round($sgst, 2),
                'igst'           => round($igst, 2),
                'total_discount' => round($totalDisc, 2),
                'round_off'      => $roundOff,
                'grand_total'    => $grandTotal,
                'paid_amount'    => $paid,
                'change_amount'  => $change,
                'due_amount'     => $due,
                'payment_status' => $due <= 0 ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid'),
                'payment_method' => $request->payment_method,
                'is_gst_invoice' => true,
                'is_interstate'  => $isInterstate,
                'sale_type'      => $request->sale_type ?? 'retail',
                'status'         => 'completed',
                'notes'          => $request->notes,
            ]);

            foreach ($items as $item) {
                $sale->items()->create($item);
                $product = Product::find($item['product_id']);
                $this->stockService->adjustStock(
                    $product, $item['quantity'], 'sale', 'out',
                    "Sale #{$sale->invoice_number}",
                    Sale::class, $sale->id, $item['selling_price']
                );
            }

            AuditLog::log('sale.created', $sale);

            return response()->json([
                'success'        => true,
                'invoice_number' => $sale->invoice_number,
                'sale_id'        => $sale->id,
                'grand_total'    => $grandTotal,
                'change_amount'  => $change,
                'invoice_url'    => route('admin.sales.invoice', $sale),
            ]);
        });
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'items.product.category', 'createdBy']);
        return view('admin.sales.show', compact('sale'));
    }

    /* ── Print GST Invoice PDF ── */
    public function invoice(Sale $sale)
    {
        $sale->load(['customer', 'items.product', 'createdBy']);
        $company = Setting::group('company');
        $pdf = Pdf::loadView('admin.sales.invoice-pdf', compact('sale', 'company'))
                  ->setPaper('A4', 'portrait')
                  ->setOption('defaultFont', 'dejavu sans');
        return $pdf->stream("Invoice-{$sale->invoice_number}.pdf");
    }

    /* ── Process Return ── */
    public function processReturn(Request $request, Sale $sale)
    {
        $request->validate([
            'items'               => 'required|array|min:1',
            'items.*.sale_item_id'=> 'required|exists:sale_items,id',
            'items.*.quantity'    => 'required|numeric|min:0.001',
            'reason'              => 'required|string|max:500',
        ]);

        DB::transaction(function () use ($request, $sale) {
            foreach ($request->items as $row) {
                $saleItem = $sale->items()->findOrFail($row['sale_item_id']);
                $product  = $saleItem->product;
                $this->stockService->adjustStock(
                    $product, $row['quantity'], 'return', 'in',
                    "Return for Sale #{$sale->invoice_number}. Reason: {$request->reason}",
                    Sale::class, $sale->id
                );
            }
            $sale->update(['status' => 'returned']);
            AuditLog::log('sale.returned', $sale);
        });

        return back()->with('success', 'Sale return processed and stock updated.');
    }
}

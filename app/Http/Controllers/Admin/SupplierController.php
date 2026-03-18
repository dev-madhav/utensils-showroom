<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Supplier, AuditLog};
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::latest();
        if ($s = $request->search) {
            $query->where('name', 'like', "%$s%")
                  ->orWhere('phone', 'like', "%$s%")
                  ->orWhere('gst_number', 'like', "%$s%");
        }
        if ($request->status) $query->where('status', $request->status);
        $suppliers = $query->paginate(15)->withQueryString();
        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('admin.suppliers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'company_name'    => 'nullable|string|max:255',
            'email'           => 'nullable|email|unique:suppliers,email',
            'phone'           => 'required|string|max:15',
            'alternate_phone' => 'nullable|string|max:15',
            'address'         => 'nullable|string',
            'city'            => 'nullable|string|max:100',
            'state'           => 'nullable|string|max:100',
            'pincode'         => 'nullable|string|max:10',
            'gst_number'      => 'nullable|string|max:20',
            'pan_number'      => 'nullable|string|max:20',
            'opening_balance' => 'nullable|numeric|min:0',
            'balance_type'    => 'nullable|in:payable,receivable',
            'status'          => 'required|in:active,inactive',
            'notes'           => 'nullable|string',
        ]);

        $supplier = Supplier::create($data);
        AuditLog::log('supplier.created', $supplier);

        return redirect()->route('admin.suppliers.index')
            ->with('success', "Supplier '{$supplier->name}' added.");
    }

    public function show(Supplier $supplier)
    {
        $supplier->load('purchases.items');
        $recentPurchases = $supplier->purchases()->with('items')->latest('purchase_date')->limit(10)->get();
        return view('admin.suppliers.show', compact('supplier', 'recentPurchases'));
    }

    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'company_name'    => 'nullable|string|max:255',
            'email'           => "nullable|email|unique:suppliers,email,{$supplier->id}",
            'phone'           => 'required|string|max:15',
            'alternate_phone' => 'nullable|string|max:15',
            'address'         => 'nullable|string',
            'city'            => 'nullable|string|max:100',
            'state'           => 'nullable|string|max:100',
            'pincode'         => 'nullable|string|max:10',
            'gst_number'      => 'nullable|string|max:20',
            'pan_number'      => 'nullable|string|max:20',
            'opening_balance' => 'nullable|numeric|min:0',
            'balance_type'    => 'nullable|in:payable,receivable',
            'status'          => 'required|in:active,inactive',
            'notes'           => 'nullable|string',
        ]);

        $supplier->update($data);
        AuditLog::log('supplier.updated', $supplier);

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'Supplier updated.');
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->purchases()->exists()) {
            return back()->with('error', 'Cannot delete supplier with purchase history.');
        }
        AuditLog::log('supplier.deleted', $supplier);
        $supplier->delete();
        return back()->with('success', 'Supplier deleted.');
    }
}

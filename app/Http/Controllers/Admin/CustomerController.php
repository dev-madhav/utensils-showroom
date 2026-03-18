<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Customer, AuditLog};
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::latest();
        if ($s = $request->search) {
            $query->where('name', 'like', "%$s%")
                  ->orWhere('phone', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%");
        }
        if ($request->type)   $query->where('customer_type', $request->type);
        if ($request->status) $query->where('status', $request->status);

        $customers = $query->paginate(15)->withQueryString();
        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        $types = config('showroom.customer_types');
        return view('admin.customers.create', compact('types'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'nullable|email|unique:customers,email',
            'phone'         => 'required|string|max:15',
            'alternate_phone'=> 'nullable|string|max:15',
            'address'       => 'nullable|string',
            'city'          => 'nullable|string|max:100',
            'state'         => 'nullable|string|max:100',
            'pincode'       => 'nullable|string|max:10',
            'gst_number'    => 'nullable|string|max:20',
            'pan_number'    => 'nullable|string|max:20',
            'dob'           => 'nullable|date',
            'customer_type' => 'required|in:retail,wholesale,vip',
            'credit_limit'  => 'nullable|numeric|min:0',
            'status'        => 'required|in:active,inactive',
            'notes'         => 'nullable|string',
        ]);

        $customer = Customer::create($data);
        AuditLog::log('customer.created', $customer);

        return redirect()->route('admin.customers.index')
            ->with('success', "Customer '{$customer->name}' added.");
    }

    public function show(Customer $customer)
    {
        $customer->load('sales.items');
        $recentSales    = $customer->sales()->with('items')->latest('sale_date')->limit(10)->get();
        $totalPurchased = $customer->sales()->completed()->sum('grand_total');
        $totalOrders    = $customer->sales()->completed()->count();
        return view('admin.customers.show', compact('customer', 'recentSales', 'totalPurchased', 'totalOrders'));
    }

    public function edit(Customer $customer)
    {
        $types = config('showroom.customer_types');
        return view('admin.customers.edit', compact('customer', 'types'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => "nullable|email|unique:customers,email,{$customer->id}",
            'phone'         => 'required|string|max:15',
            'alternate_phone'=> 'nullable|string|max:15',
            'address'       => 'nullable|string',
            'city'          => 'nullable|string|max:100',
            'state'         => 'nullable|string|max:100',
            'pincode'       => 'nullable|string|max:10',
            'gst_number'    => 'nullable|string|max:20',
            'pan_number'    => 'nullable|string|max:20',
            'dob'           => 'nullable|date',
            'customer_type' => 'required|in:retail,wholesale,vip',
            'credit_limit'  => 'nullable|numeric|min:0',
            'status'        => 'required|in:active,inactive',
            'notes'         => 'nullable|string',
        ]);

        $customer->update($data);
        AuditLog::log('customer.updated', $customer);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer updated.');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->sales()->exists()) {
            return back()->with('error', 'Cannot delete customer with sales history.');
        }
        AuditLog::log('customer.deleted', $customer);
        $customer->delete();
        return back()->with('success', 'Customer deleted.');
    }

    /* AJAX: search customers for POS */
    public function search(Request $request)
    {
        $customers = Customer::active()
            ->where('name', 'like', "%{$request->q}%")
            ->orWhere('phone', 'like', "%{$request->q}%")
            ->limit(10)
            ->get(['id', 'name', 'phone', 'gst_number', 'customer_type']);
        return response()->json($customers);
    }
}

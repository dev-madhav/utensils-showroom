<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Brand, AuditLog};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $query = Brand::withCount('products')->latest();
        if ($s = $request->search) $query->where('name', 'like', "%$s%");
        if ($request->status)      $query->where('status', $request->status);
        $brands = $query->paginate(15)->withQueryString();
        return view('admin.brands.index', compact('brands'));
    }

    public function create()
    {
        return view('admin.brands.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255|unique:brands,name',
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
            'logo'        => 'nullable|image|max:1024',
        ]);

        $data['slug'] = Str::slug($data['name']);
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('brands', 'public');
        }

        $brand = Brand::create($data);
        AuditLog::log('brand.created', $brand);
        return redirect()->route('admin.brands.index')->with('success', "Brand '{$brand->name}' created.");
    }

    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand)
    {
        $data = $request->validate([
            'name'        => "required|string|max:255|unique:brands,name,{$brand->id}",
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
            'logo'        => 'nullable|image|max:1024',
        ]);

        if ($request->hasFile('logo')) {
            if ($brand->logo) Storage::disk('public')->delete($brand->logo);
            $data['logo'] = $request->file('logo')->store('brands', 'public');
        }

        $brand->update($data);
        AuditLog::log('brand.updated', $brand);
        return redirect()->route('admin.brands.index')->with('success', 'Brand updated.');
    }

    public function destroy(Brand $brand)
    {
        if ($brand->products()->exists()) {
            return back()->with('error', 'Cannot delete brand that has products.');
        }
        if ($brand->logo) Storage::disk('public')->delete($brand->logo);
        AuditLog::log('brand.deleted', $brand);
        $brand->delete();
        return back()->with('success', 'Brand deleted.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends AdminBaseController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index(Request $request)
    {
        $query = Supplier::where('is_active', true);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('supplier_name', 'like', "%{$s}%")
                    ->orWhere('supplier_code', 'like', "%{$s}%")
                    ->orWhere('supplier_email', 'like', "%{$s}%")
                    ->orWhere('city', 'like', "%{$s}%")
                    ->orWhere('country', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $suppliers = $query->orderBy('supplier_name')->paginate(25)->withQueryString();

        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('admin.suppliers.form', [
            'page_title' => 'Add Supplier',
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateSupplier($request);
        $data['is_active'] = true;
        $data['status'] = 'active';
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        Supplier::create($data);

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', 'Supplier created successfully.');
    }

    public function edit(int $id)
    {
        $supplier = Supplier::where('is_active', true)->findOrFail($id);

        return view('admin.suppliers.form', [
            'page_title' => 'Edit Supplier',
            'mode' => 'edit',
            'item' => $supplier,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $supplier = Supplier::where('is_active', true)->findOrFail($id);
        $data = $this->validateSupplier($request, $id);
        $data['updated_by'] = auth()->id();

        $supplier->update($data);

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', 'Supplier updated successfully.');
    }

    public function destroy(int $id)
    {
        $supplier = Supplier::where('is_active', true)->findOrFail($id);

        $supplier->update([
            'is_active' => false,
            'updated_by' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', 'Supplier removed successfully.');
    }

    private function validateSupplier(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'supplier_code' => ['required', 'string', 'max:50',
                'unique:suppliers,supplier_code' . ($ignoreId ? ",{$ignoreId}" : '')],
            'supplier_name' => ['required', 'string', 'max:255'],
            'facts_supplier_code' => ['nullable', 'string', 'max:50'],
            'country' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'address_1' => ['required', 'string', 'max:255'],
            'address_2' => ['nullable', 'string', 'max:255'],
            'contact_number' => ['nullable', 'string', 'max:50'],
            'supplier_email' => ['nullable', 'email', 'max:255'],
            'status' => ['nullable', 'string'],
        ]);
    }
}
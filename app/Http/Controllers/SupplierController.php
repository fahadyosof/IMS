<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    // API: Display all suppliers
    public function list()
    {
        return response()->json(Supplier::all(), 200);
    }

    // API: Create supplier
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:suppliers,email',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
        ]);

        $supplier = Supplier::create($validatedData);

        return response()->json($supplier, 201);
    }

    // API: Display one supplier
    public function show(Supplier $supplier)
    {
        return response()->json($supplier, 200);
    }

    // API: Update supplier
    public function update(Request $request, Supplier $supplier)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'nullable',
                'email',
                Rule::unique('suppliers', 'email')->ignore($supplier->id),
            ],
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
        ]);

        $supplier->update($validatedData);

        return response()->json($supplier, 200);
    }

    // API: Delete supplier
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return response()->json([
            'message' => 'Supplier deleted successfully'
        ], 200);
    }

    // WEB: Display suppliers
    public function pageIndex(Request $request)
    {
        $query = Supplier::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $suppliers = $query->latest()->get();

        $totalSuppliers = Supplier::count();

        $editingSupplier = $request->filled('edit')
            ? Supplier::find($request->edit)
            : null;

        return view('suppliers.index', compact(
            'suppliers',
            'totalSuppliers',
            'editingSupplier'
        ));
    }

    // WEB: Create supplier
    public function pageStore(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:suppliers,email',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
        ]);

        Supplier::create($validatedData);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier created successfully.');
    }

    // WEB: Update supplier
    public function pageUpdate(Request $request, Supplier $supplier)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'nullable',
                'email',
                Rule::unique('suppliers', 'email')->ignore($supplier->id),
            ],
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
        ]);

        $supplier->update($validatedData);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier updated successfully.');
    }

    // WEB: Delete supplier
    public function pageDestroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    // API: Display all customers
    public function list()
    {
        return response()->json(Customer::all(), 200);
    }

    // API: Create customer
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
        ]);

        $customer = Customer::create($validatedData);

        return response()->json($customer, 201);
    }

    // API: Display one customer
    public function show(Customer $customer)
    {
        return response()->json($customer, 200);
    }

    // API: Update customer
    public function update(Request $request, Customer $customer)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('customers', 'email')->ignore($customer->id),
            ],
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
        ]);

        $customer->update($validatedData);

        return response()->json($customer, 200);
    }

    // API: Delete customer
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return response()->json([
            'message' => 'Customer deleted successfully'
        ], 200);
    }

    // WEB: Display customers
    public function pageIndex(Request $request)
    {
        $query = Customer::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $query->latest()->get();

        $totalCustomers = Customer::count();

        $editingCustomer = $request->filled('edit')
            ? Customer::find($request->edit)
            : null;

        return view('customers.index', compact(
            'customers',
            'totalCustomers',
            'editingCustomer'
        ));
    }

    // WEB: Create customer
    public function pageStore(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
        ]);

        Customer::create($validatedData);

        return redirect()->route('customers.index')
            ->with('success', 'Customer created successfully.');
    }

    // WEB: Update customer
    public function pageUpdate(Request $request, Customer $customer)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('customers', 'email')->ignore($customer->id),
            ],
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
        ]);

        $customer->update($validatedData);

        return redirect()->route('customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    // WEB: Delete customer
    public function pageDestroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Customer deleted successfully.');
    }
}

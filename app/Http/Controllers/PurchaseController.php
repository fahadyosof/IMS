<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    // API: Display all purchases
    public function list()
    {
        $purchases = Purchase::with(['supplier', 'items.product'])
            ->latest()
            ->get();

        return response()->json([
            'purchases' => $purchases
        ], 200);
    }

    // API: Create purchase
    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_cost' => 'required|numeric|min:0',
        ]);

        $purchase = $this->createPurchase($validated);

        return response()->json([
            'message' => 'Purchase created successfully',
            'purchase' => $purchase->load(['supplier', 'items.product'])
        ], 201);
    }

    // API: Display one purchase
    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'items.product']);

        return response()->json([
            'purchase' => $purchase
        ], 200);
    }

    // API: Update purchase details
    public function update(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $purchase->update($validated);

        return response()->json([
            'message' => 'Purchase updated successfully',
            'purchase' => $purchase->load(['supplier', 'items.product'])
        ], 200);
    }

    // API: Delete purchase
    public function destroy(Purchase $purchase)
    {
        $this->deletePurchase($purchase);

        return response()->json([
            'message' => 'Purchase deleted successfully'
        ], 200);
    }

    // Shared purchase creation logic
    private function createPurchase(array $validated)
    {
        return DB::transaction(function () use ($validated) {

            $purchase = Purchase::create([
                'supplier_id' => $validated['supplier_id'],
                'purchase_date' => $validated['purchase_date'],
                'total_amount' => 0,
                'notes' => $validated['notes'] ?? null,
            ]);

            $totalAmount = 0;

            foreach ($validated['items'] as $item) {
                $product = Product::whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $subtotal = $item['quantity'] * $item['unit_cost'];

                $purchase->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'subtotal' => $subtotal,
                ]);

                $product->increment('quantity', $item['quantity']);

                $totalAmount += $subtotal;
            }

            $purchase->update([
                'total_amount' => $totalAmount
            ]);

            return $purchase->load(['supplier', 'items.product']);
        });
    }

    // Shared purchase deletion logic
    private function deletePurchase(Purchase $purchase)
    {
        DB::transaction(function () use ($purchase) {

            $purchase->load('items');

            foreach ($purchase->items as $item) {
                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($product) {
                    $product->decrement('quantity', $item->quantity);
                }
            }

            $purchase->delete();
        });
    }

    // WEB: Display purchases
    public function pageIndex()
    {
        $purchases = Purchase::with(['supplier', 'items.product'])
            ->latest()
            ->get();

        $suppliers = Supplier::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        $totalPurchases = Purchase::count();
        $totalAmount = Purchase::sum('total_amount');

        return view('purchases.index', compact(
            'purchases',
            'suppliers',
            'products',
            'totalPurchases',
            'totalAmount'
        ));
    }

    // WEB: Create purchase
    public function pageStore(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_cost' => 'required|numeric|min:0',
        ]);

        $this->createPurchase($validated);

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase created successfully. Product stock updated.');
    }

    // WEB: Delete purchase
    public function pageDestroy(Purchase $purchase)
    {
        $this->deletePurchase($purchase);

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase deleted successfully. Product stock adjusted.');
    }
}

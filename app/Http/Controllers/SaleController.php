<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    // API: Display all sales
    public function list()
    {
        $sales = Sale::with(['customer', 'items.product'])
            ->latest()
            ->get();

        return response()->json(['sales' => $sales], 200);
    }

    // API: Create sale
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'sale_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $sale = $this->createSale($validated);

        return response()->json([
            'message' => 'Sale created successfully',
            'sale' => $sale->load(['customer', 'items.product'])
        ], 201);
    }

    // API: Display one sale
    public function show(Sale $sale)
    {
        return response()->json([
            'sale' => $sale->load(['customer', 'items.product'])
        ], 200);
    }

    // API: Update sale details
    public function update(Request $request, Sale $sale)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'sale_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $sale->update($validated);

        return response()->json([
            'message' => 'Sale updated successfully',
            'sale' => $sale->load(['customer', 'items.product'])
        ], 200);
    }

    // API: Delete sale
    public function destroy(Sale $sale)
    {
        $this->deleteSale($sale);

        return response()->json([
            'message' => 'Sale deleted successfully'
        ], 200);
    }

    // Shared sale creation logic
    private function createSale(array $validated)
    {
        return DB::transaction(function () use ($validated) {

            $sale = Sale::create([
                'customer_id' => $validated['customer_id'],
                'sale_date' => $validated['sale_date'],
                'total_amount' => 0,
                'notes' => $validated['notes'] ?? null,
            ]);

            $totalAmount = 0;

            foreach ($validated['items'] as $item) {

                $product = Product::whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($product->quantity < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => [
                            'Insufficient stock for product: ' . $product->name
                        ]
                    ]);
                }

                $subtotal = $item['quantity'] * $item['unit_price'];

                $sale->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $subtotal,
                ]);

                $product->decrement('quantity', $item['quantity']);

                $totalAmount += $subtotal;
            }

            $sale->update(['total_amount' => $totalAmount]);

            return $sale->load(['customer', 'items.product']);
        });
    }

    // Shared sale deletion logic
    private function deleteSale(Sale $sale)
    {
        DB::transaction(function () use ($sale) {

            $sale->load('items');

            foreach ($sale->items as $item) {
                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($product) {
                    $product->increment('quantity', $item->quantity);
                }
            }

            $sale->delete();
        });
    }

    // WEB: Display sales
    public function pageIndex()
    {
        $sales = Sale::with(['customer', 'items.product'])
            ->latest()
            ->get();

        $customers = Customer::orderBy('name')->get();
        $products = Product::where('quantity', '>', 0)
            ->orderBy('name')
            ->get();

        $totalSales = Sale::count();
        $totalRevenue = Sale::sum('total_amount');

        return view('sales.index', compact(
            'sales',
            'customers',
            'products',
            'totalSales',
            'totalRevenue'
        ));
    }

    // WEB: Create sale
    public function pageStore(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'sale_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $this->createSale($validated);

        return redirect()->route('sales.index')
            ->with('success', 'Sale created successfully. Product stock updated.');
    }

    // WEB: Delete sale
    public function pageDestroy(Sale $sale)
    {
        $this->deleteSale($sale);

        return redirect()->route('sales.index')
            ->with('success', 'Sale deleted successfully. Product stock restored.');
    }
}

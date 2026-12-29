<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Sale;
use App\Models\Purchase;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // API: Dashboard Report
    public function dashboard()
    {
        return response()->json([
            'total_products' => Product::count(),
            'total_customers' => Customer::count(),
            'total_suppliers' => Supplier::count(),
            'total_sales' => Sale::count(),
            'total_purchases' => Purchase::count(),
            'total_sales_amount' => Sale::sum('total_amount'),
            'total_purchases_amount' => Purchase::sum('total_amount'),
        ], 200);
    }

    // API: Sales Report
    public function sales()
    {
        $sales = Sale::with(['customer', 'items.product'])
            ->latest()
            ->get();

        return response()->json([
            'sales' => $sales,
            'total_sales' => $sales->count(),
            'total_amount' => $sales->sum('total_amount'),
        ], 200);
    }

    // API: Purchases Report
    public function purchases()
    {
        $purchases = Purchase::with(['supplier', 'items.product'])
            ->latest()
            ->get();

        return response()->json([
            'purchases' => $purchases,
            'total_purchases' => $purchases->count(),
            'total_amount' => $purchases->sum('total_amount'),
        ], 200);
    }

    // API: Inventory Report
    public function inventory()
    {
        $products = Product::with('category')->get();

        return response()->json([
            'products' => $products,
            'total_products' => $products->count(),
            'total_stock' => Product::sum('quantity'),
        ], 200);
    }

    // WEB: Reports Page
    public function pageIndex(Request $request)
    {
        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $salesQuery = Sale::with(['customer', 'items.product']);
        $purchasesQuery = Purchase::with(['supplier', 'items.product']);

        if ($startDate) {
            $salesQuery->whereDate('sale_date', '>=', $startDate);
            $purchasesQuery->whereDate('purchase_date', '>=', $startDate);
        }

        if ($endDate) {
            $salesQuery->whereDate('sale_date', '<=', $endDate);
            $purchasesQuery->whereDate('purchase_date', '<=', $endDate);
        }

        $sales = $salesQuery->latest()->get();
        $purchases = $purchasesQuery->latest()->get();

        $products = Product::orderBy('name')->get();

        $totalProducts = Product::count();
        $totalCustomers = Customer::count();
        $totalSuppliers = Supplier::count();
        $totalStock = Product::sum('quantity');

        $totalSales = $sales->count();
        $totalPurchases = $purchases->count();

        $salesRevenue = $sales->sum('total_amount');
        $purchaseAmount = $purchases->sum('total_amount');

        $lowStockProducts = Product::where('quantity', '<=', 5)
            ->orderBy('quantity')
            ->get();

        return view('reports.index', compact(
            'sales',
            'purchases',
            'products',
            'totalProducts',
            'totalCustomers',
            'totalSuppliers',
            'totalStock',
            'totalSales',
            'totalPurchases',
            'salesRevenue',
            'purchaseAmount',
            'lowStockProducts',
            'startDate',
            'endDate'
        ));
    }
}

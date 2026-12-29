<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Sale;
use App\Models\Purchase;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCustomers = Customer::count();
        $totalSuppliers = Supplier::count();
        $totalStock = Product::sum('quantity');

        $totalSales = Sale::count();
        $totalPurchases = Purchase::count();

        $salesRevenue = Sale::sum('total_amount');
        $purchaseAmount = Purchase::sum('total_amount');

        return view('dashboard.index', compact(
            'totalProducts',
            'totalCustomers',
            'totalSuppliers',
            'totalStock',
            'totalSales',
            'totalPurchases',
            'salesRevenue',
            'purchaseAmount'
        ));
    }
}


@extends('layouts.app')

@section('title', 'Reports | IMS')
@section('page-title', 'Reports & Analytics')

@section('content')

<div class="space-y-6">

    {{-- Date Filter --}}
      <!-- <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800">
                Filter Reports
            </h2>
            <a href="{{ route('reports.index') }}"
               class="text-sm text-teal-600 hover:text-teal-700">
                Reset Filter
            </a>
        </div> 

        <form method="GET" action="{{ route('reports.index') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Start Date
                </label>
                <input type="date" name="start_date"
                       value="{{ $startDate }}"
                       class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    End Date
                </label>
                <input type="date" name="end_date"
                       value="{{ $endDate }}"
                       class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
            </div>

            <div class="flex items-end">
                <button type="submit"
                        class="w-full bg-teal-600 hover:bg-teal-700 text-white rounded-lg px-5 py-2.5 font-medium">
                    Apply Filter
                </button>
            </div>

        </form> -->

        @if($errors->any())
            <p class="text-red-600 text-sm mt-3">
                {{ $errors->first() }}
            </p>
        @endif
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <p class="text-sm text-gray-500">Total Products</p>
            <h3 class="text-2xl font-bold text-gray-800 mt-2">
                {{ number_format($totalProducts) }}
            </h3>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <p class="text-sm text-gray-500">Total Customers</p>
            <h3 class="text-2xl font-bold text-gray-800 mt-2">
                {{ number_format($totalCustomers) }}
            </h3>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <p class="text-sm text-gray-500">Total Suppliers</p>
            <h3 class="text-2xl font-bold text-gray-800 mt-2">
                {{ number_format($totalSuppliers) }}
            </h3>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <p class="text-sm text-gray-500">Total Stock</p>
            <h3 class="text-2xl font-bold text-gray-800 mt-2">
                {{ number_format($totalStock) }}
            </h3>
        </div>

    </div>

    {{-- Financial Summary --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <p class="text-sm text-gray-500">Sales Revenue</p>
            <h3 class="text-2xl font-bold text-teal-600 mt-2">
                ${{ number_format($salesRevenue, 2) }}
            </h3>
            <p class="text-sm text-gray-500 mt-2">
                {{ $totalSales }} sales transactions
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <p class="text-sm text-gray-500">Purchase Amount</p>
            <h3 class="text-2xl font-bold text-blue-600 mt-2">
                ${{ number_format($purchaseAmount, 2) }}
            </h3>
            <p class="text-sm text-gray-500 mt-2">
                {{ $totalPurchases }} purchase transactions
            </p>
        </div>

    </div>

    {{-- Sales Report --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <div class="p-5 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">
                Sales Report
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Sales transactions within the selected date range.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-3">ID</th>
                        <th class="px-5 py-3">Customer</th>
                        <th class="px-5 py-3">Date</th>
                        <th class="px-5 py-3">Items</th>
                        <th class="px-5 py-3">Total Amount</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($sales as $sale)
                        <tr>
                            <td class="px-5 py-3">#{{ $sale->id }}</td>

                            <td class="px-5 py-3 font-medium text-gray-800">
                                {{ $sale->customer->name ?? 'N/A' }}
                            </td>

                            <td class="px-5 py-3 text-gray-600">
                                {{ $sale->sale_date }}
                            </td>

                            <td class="px-5 py-3">
                                {{ $sale->items->count() }}
                            </td>

                            <td class="px-5 py-3 font-semibold text-teal-600">
                                ${{ number_format($sale->total_amount, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"
                                class="px-5 py-8 text-center text-gray-500">
                                No sales records found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-gray-200 flex justify-between">
            <span class="font-semibold text-gray-700">
                Total Sales
            </span>
            <span class="font-bold text-teal-600">
                ${{ number_format($salesRevenue, 2) }}
            </span>
        </div>

    </div>

    {{-- Purchases Report --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <div class="p-5 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">
                Purchases Report
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Purchase transactions within the selected date range.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-3">ID</th>
                        <th class="px-5 py-3">Supplier</th>
                        <th class="px-5 py-3">Date</th>
                        <th class="px-5 py-3">Items</th>
                        <th class="px-5 py-3">Total Amount</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($purchases as $purchase)
                        <tr>
                            <td class="px-5 py-3">
                                #{{ $purchase->id }}
                            </td>

                            <td class="px-5 py-3 font-medium text-gray-800">
                                {{ $purchase->supplier->name ?? 'N/A' }}
                            </td>

                            <td class="px-5 py-3 text-gray-600">
                                {{ $purchase->purchase_date }}
                            </td>

                            <td class="px-5 py-3">
                                {{ $purchase->items->count() }}
                            </td>

                            <td class="px-5 py-3 font-semibold text-blue-600">
                                ${{ number_format($purchase->total_amount, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"
                                class="px-5 py-8 text-center text-gray-500">
                                No purchase records found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-gray-200 flex justify-between">
            <span class="font-semibold text-gray-700">
                Total Purchases
            </span>
            <span class="font-bold text-blue-600">
                ${{ number_format($purchaseAmount, 2) }}
            </span>
        </div>

    </div>

    {{-- Inventory Report --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <div class="p-5 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">
                Inventory Report
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Current product stock levels.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-3">Product</th>
                        <th class="px-5 py-3">SKU</th>
                        <th class="px-5 py-3">Price</th>
                        <th class="px-5 py-3">Quantity</th>
                        <th class="px-5 py-3">Stock Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($products as $product)
                        <tr>
                            <td class="px-5 py-3 font-medium text-gray-800">
                                {{ $product->name }}
                            </td>

                            <td class="px-5 py-3 text-gray-600">
                                {{ $product->sku }}
                            </td>

                            <td class="px-5 py-3">
                                ${{ number_format($product->price, 2) }}
                            </td>

                            <td class="px-5 py-3 font-semibold">
                                {{ $product->quantity }}
                            </td>

                            <td class="px-5 py-3">
                                @if($product->quantity == 0)
                                    <span class="px-2 py-1 rounded-full text-xs bg-red-100 text-red-700">
                                        Out of Stock
                                    </span>
                                @elseif($product->quantity <= 5)
                                    <span class="px-2 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700">
                                        Low Stock
                                    </span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                        In Stock
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"
                                class="px-5 py-8 text-center text-gray-500">
                                No products found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-gray-200">
            <span class="text-sm text-gray-600">
                Low stock products:
                <strong class="text-yellow-600">
                    {{ $lowStockProducts->count() }}
                </strong>
            </span>
        </div>

    </div>

</div>

@endsection

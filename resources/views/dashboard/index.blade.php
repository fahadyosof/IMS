
@extends('layouts.app')

@section('title', 'Dashboard | IMS')
@section('page-title', 'Dashboard')

@section('content')

    <!-- Page Heading -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Overview</h1>
            <p class="text-sm text-slate-500 mt-1">
                Here's what's happening with your inventory today.
            </p>
        </div>

        <span class="text-sm text-slate-500 bg-white border border-slate-200 px-4 py-2 rounded-lg">
            Inventory Management
        </span>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

        <div class="bg-white p-6 rounded-2xl border border-slate-200">
            <p class="text-sm text-slate-500">Total Products</p>
            <h2 class="text-3xl font-bold text-slate-900 mt-3">
                {{ $totalProducts }}
            </h2>
            <p class="text-xs text-teal-600 mt-3">Products in inventory</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200">
            <p class="text-sm text-slate-500">Total Customers</p>
            <h2 class="text-3xl font-bold text-slate-900 mt-3">
                {{ $totalCustomers }}
            </h2>
            <p class="text-xs text-teal-600 mt-3">Registered customers</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200">
            <p class="text-sm text-slate-500">Total Suppliers</p>
            <h2 class="text-3xl font-bold text-slate-900 mt-3">
                {{ $totalSuppliers }}
            </h2>
            <p class="text-xs text-teal-600 mt-3">Registered suppliers</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200">
            <p class="text-sm text-slate-500">Total Stock</p>
            <h2 class="text-3xl font-bold text-slate-900 mt-3">
                {{ number_format($totalStock) }}
            </h2>
            <p class="text-xs text-teal-600 mt-3">Units available</p>
        </div>

    </div>

    <!-- Main Dashboard Sections -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <!-- Sales Overview -->
        <div class="xl:col-span-2 bg-white p-6 rounded-2xl border border-slate-200">

            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-bold text-slate-900">Sales Overview</h3>
                    <p class="text-sm text-slate-500 mt-1">Sales performance summary</p>
                </div>

                <span class="text-xs bg-teal-50 text-teal-700 px-3 py-2 rounded-lg">
                    Overview
                </span>
            </div>

            <div class="h-64 flex items-center justify-center rounded-xl bg-slate-50 border border-dashed border-slate-300">
                <p class="text-sm text-slate-400">
                    Sales chart will appear here.
                </p>
            </div>

        </div>

        <!-- Quick Summary -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200">

            <h3 class="font-bold text-slate-900">Quick Summary</h3>
            <p class="text-sm text-slate-500 mt-1 mb-6">
                Business activity
            </p>

            <div class="space-y-5">

                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-500">Total Sales</span>
                    <span class="font-semibold text-slate-900">
                        {{ $totalSales }}
                    </span>
                </div>

                <div class="h-px bg-slate-100"></div>

                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-500">Total Purchases</span>
                    <span class="font-semibold text-slate-900">
                        {{ $totalPurchases }}
                    </span>
                </div>

                <div class="h-px bg-slate-100"></div>

                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-500">Sales Revenue</span>
                    <span class="font-semibold text-teal-600">
                        ${{ number_format($salesRevenue, 2) }}
                    </span>
                </div>

                <div class="h-px bg-slate-100"></div>

                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-500">Purchase Cost</span>
                    <span class="font-semibold text-slate-900">
                        ${{ number_format($purchaseAmount, 2) }}
                    </span>
                </div>

            </div>

        </div>

    </div>

    <!-- Recent Activity -->
    <div class="mt-8 bg-white p-6 rounded-2xl border border-slate-200">

        <div class="mb-6">
            <h3 class="font-bold text-slate-900">Recent Activity</h3>
            <p class="text-sm text-slate-500 mt-1">
                Latest inventory transactions
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-slate-200 text-xs uppercase text-slate-400">
                        <th class="py-4 font-semibold">Activity</th>
                        <th class="py-4 font-semibold">Description</th>
                        <th class="py-4 font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="3" class="py-10 text-center text-sm text-slate-400">
                            Recent activity will be connected later.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

@endsection

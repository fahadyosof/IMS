@extends('layouts.app')

@section('title', 'Dashboard | IMS')
@section('page-title', 'Dashboard')

@section('content')

    @php
        $stats = [
            ['Total Products', number_format($totalProducts), 'Products in inventory', 'products.index', 'bg-teal-50 text-teal-700',
             'M12 3l8 4.5v9L12 21l-8-4.5v-9zM4 7.5l8 4.5 8-4.5M12 12v9'],
            ['Total Stock', number_format($totalStock), 'Units available', 'products.index', 'bg-amber-50 text-amber-700',
             'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z'],
            ['Total Customers', number_format($totalCustomers), 'Registered customers', 'customers.index', 'bg-sky-50 text-sky-700',
             'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21c0-4 3.5-6 8-6s8 2 8 6'],
            ['Total Suppliers', number_format($totalSuppliers), 'Registered suppliers', 'suppliers.index', 'bg-indigo-50 text-indigo-700',
             'M3 6h11v10H3zM14 10h4l3 3v3h-7M7 16v2M17 16v2'],
            ['Total Sales', number_format($totalSales), 'Sales recorded', 'sales.index', 'bg-emerald-50 text-emerald-700',
             'M3 4h3l2.5 11h10L21 7H7M10 20h.01M17 20h.01'],
            ['Total Purchases', number_format($totalPurchases), 'Purchases recorded', 'purchases.index', 'bg-rose-50 text-rose-700',
             'M12 3v12M7 10l5 5 5-5M4 20h16'],
        ];

        $revenue = (float) $salesRevenue;
        $cost = (float) $purchaseAmount;
        $difference = $revenue - $cost;
        $amountMax = max($revenue, $cost, 1);
        $transactions = $totalSales + $totalPurchases;
        $salesShare = $transactions > 0 ? round($totalSales / $transactions * 100, 1) : 0;
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-slate-900">Overview</h1>
        <p class="mt-1 text-sm text-slate-500">Here's what's happening with your inventory today.</p>
    </div>

    <!-- Statistics -->
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($stats as [$label, $value, $hint, $route, $tone, $icon])
            <a href="{{ route($route) }}" class="ims-card ims-card-link">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm text-slate-500">{{ $label }}</p>
                        <p class="mt-2 break-words text-3xl font-extrabold text-slate-900">{{ $value }}</p>
                    </div>
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $tone }}">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}" /></svg>
                    </span>
                </div>
                <p class="mt-3 text-xs text-slate-500">{{ $hint }}</p>
            </a>
        @endforeach
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        <div class="ims-card xl:col-span-2">
            <h3 class="font-bold text-slate-900">Sales revenue and purchase cost</h3>
            <p class="mt-1 text-sm text-slate-500">All-time totals</p>

            <div class="mt-6 grid grid-cols-2 gap-4 sm:gap-10">
                @foreach ([['Sales revenue', $revenue, '#0f766e'], ['Purchase cost', $cost, '#f2b544']] as [$name, $amount, $color])
                    <div class="text-center">
                        <div class="flex h-52 items-end justify-center border-b border-slate-200">
                            <div class="ims-bar w-full max-w-28 rounded-t-xl" aria-hidden="true"
                                 style="height: {{ max($amount, 0) / $amountMax * 100 }}%; background: {{ $color }}"></div>
                        </div>
                        <p class="mt-3 break-words text-lg font-extrabold text-slate-900">${{ number_format($amount, 2) }}</p>
                        <p class="text-xs text-slate-500">{{ $name }}</p>
                    </div>
                @endforeach
            </div>

            <p class="mt-5 rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-600">
                Revenue minus purchases:
                <strong class="{{ $difference < 0 ? 'text-rose-600' : 'text-teal-700' }}">
                    {{ $difference < 0 ? '-' : '' }}${{ number_format(abs($difference), 2) }}
                </strong>
            </p>
        </div>

        <div class="ims-card">
            <h3 class="font-bold text-slate-900">Transaction mix</h3>
            <p class="mt-1 text-sm text-slate-500">Number of sales and purchases</p>

            <div class="mx-auto mt-6 flex h-48 w-48 items-center justify-center rounded-full" aria-hidden="true"
                 style="background: {{ $transactions > 0 ? "conic-gradient(#0f766e 0 {$salesShare}%, #f2b544 {$salesShare}% 100%)" : '#e2e8f0' }}">
                <div class="flex h-32 w-32 flex-col items-center justify-center rounded-full bg-white">
                    <span class="text-2xl font-extrabold">{{ number_format($transactions) }}</span>
                    <span class="text-xs text-slate-500">transactions</span>
                </div>
            </div>

            <div class="mt-6 space-y-3 text-sm">
                <p class="flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full bg-[#0f766e]"></span> Sales
                    <strong class="ml-auto">{{ number_format($totalSales) }}</strong>
                </p>
                <p class="flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full bg-[#f2b544]"></span> Purchases
                    <strong class="ml-auto">{{ number_format($totalPurchases) }}</strong>
                </p>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="ims-card mt-6">
        <h3 class="font-bold text-slate-900">Recent Activity</h3>
        <p class="mt-1 text-sm text-slate-500">Latest inventory transactions</p>

        <div class="mt-4 rounded-xl border border-dashed border-slate-300 px-4 py-10 text-center">
            <p class="text-sm font-semibold text-slate-700">Recent activity isn't connected yet</p>
            <p class="mt-1 text-sm text-slate-500">View your latest records on the transaction pages.</p>
            <div class="mt-4 flex flex-wrap justify-center gap-3">
                <a href="{{ route('sales.index') }}" class="ims-btn ims-btn-primary">View sales</a>
                <a href="{{ route('purchases.index') }}" class="ims-btn ims-btn-secondary">View purchases</a>
            </div>
        </div>
    </div>

@endsection
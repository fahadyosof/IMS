
@extends('layouts.app')

@section('title', 'Products | IMS')
@section('page-title', 'Products')

@section('content')

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Products</h1>
            <p class="text-sm text-slate-500 mt-1">
                Manage and monitor your inventory products.
            </p>
        </div>

        <a href="{{ route('products.create') }}"
           class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-3 rounded-xl text-sm font-semibold transition">
            + Add Product
        </a>
    </div>

    <!-- Product Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">

        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-sm text-slate-500">Total Products</p>
            <h2 class="text-2xl font-bold mt-2">{{ $totalProducts }}</h2>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-sm text-slate-500">Total Stock</p>
            <h2 class="text-2xl font-bold mt-2">{{ number_format($totalStock) }}</h2>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-sm text-slate-500">Low Stock Products</p>
            <h2 class="text-2xl font-bold text-amber-600 mt-2">{{ $lowStockProducts }}</h2>
        </div>

    </div>

    <!-- Search -->
    <form action="{{ route('products.index') }}" method="GET"
          class="bg-white border border-slate-200 rounded-2xl p-5 mb-6">

        <div class="flex flex-col sm:flex-row gap-4">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search products by name or SKU..."
                class="flex-1 border border-slate-200 rounded-xl px-4 py-3 text-sm outline-none focus:border-teal-500"
            >

            <button type="submit"
                    class="bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-xl text-sm font-medium">
                Search
            </button>

            <a href="{{ route('products.index') }}"
               class="border border-slate-200 px-6 py-3 rounded-xl text-sm text-center">
                Reset
            </a>
        </div>
    </form>

    <!-- Products Table -->
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

        <div class="p-6 border-b border-slate-100">
            <h3 class="font-bold text-slate-900">Product List</h3>
            <p class="text-sm text-slate-500 mt-1">
                All products registered in your inventory.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead class="bg-slate-50">
                    <tr class="text-xs uppercase text-slate-400">
                        <th class="px-6 py-4 font-semibold">Product</th>
                        <th class="px-6 py-4 font-semibold">SKU</th>
                        <th class="px-6 py-4 font-semibold">Category</th>
                        <th class="px-6 py-4 font-semibold">Price</th>
                        <th class="px-6 py-4 font-semibold">Stock</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold text-right">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($products as $product)

                        <tr class="border-t border-slate-100 hover:bg-slate-50">

                            <td class="px-6 py-4 font-medium text-slate-800">
                                {{ $product->name }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ $product->sku }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-500">
                                —
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-600">
                                ${{ number_format($product->price, 2) }}
                            </td>

                            <td class="px-6 py-4 text-sm font-medium">
                                {{ $product->quantity }}
                            </td>

                            <td class="px-6 py-4">

                                @if ($product->quantity == 0)
                                    <span class="text-xs bg-red-100 text-red-700 px-3 py-1 rounded-full">
                                        Out of Stock
                                    </span>
                                @elseif ($product->quantity <= 5)
                                    <span class="text-xs bg-amber-100 text-amber-700 px-3 py-1 rounded-full">
                                        Low Stock
                                    </span>
                                @else
                                    <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                        In Stock
                                    </span>
                                @endif

                            </td>

                            <td class="px-6 py-4 text-right whitespace-nowrap">

                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="text-teal-600 hover:text-teal-800 text-sm font-medium mr-3">
                                    Edit
                                </a>

                                <form action="{{ route('products.destroy', $product->id) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this product?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800 text-sm font-medium">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-400">
                                No products available yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="p-5 border-t border-slate-100">
            <p class="text-xs text-slate-400">
                Showing {{ $products->count() }} products
            </p>
        </div>

    </div>

@endsection

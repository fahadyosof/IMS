@extends('layouts.app')

@section('title', 'Products | IMS')
@section('page-title', 'Products')

@section('content')

    @include('partials.flash')

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Products</h1>
            <p class="mt-1 text-sm text-slate-500">Manage and monitor your inventory products.</p>
        </div>
        <a href="{{ route('products.create') }}" class="ims-btn ims-btn-primary">+ Add Product</a>
    </div>

    <!-- Product Statistics -->
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        @foreach ([
            ['Total Products', $totalProducts, 'text-slate-900'],
            ['Total Stock', number_format($totalStock), 'text-teal-700'],
            ['Low Stock Products', $lowStockProducts, 'text-amber-600'],
        ] as [$label, $value, $tone])
            <div class="ims-card">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <p class="mt-2 text-3xl font-extrabold {{ $tone }}">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <!-- Search -->
    <form action="{{ route('products.index') }}" method="GET" class="ims-card mb-6 flex flex-col gap-3 sm:flex-row">
        <input type="search" name="search" value="{{ request('search') }}" aria-label="Search products"
               placeholder="Search products by name or SKU..." class="ims-input sm:flex-1">
        <button type="submit" class="ims-btn ims-btn-primary">Search</button>
        <a href="{{ route('products.index') }}" class="ims-btn ims-btn-secondary">Reset</a>
    </form>

    <!-- Products Table -->
    <div class="ims-card overflow-hidden !p-0">
        <div class="border-b border-slate-100 p-5 sm:p-6">
            <h3 class="font-bold text-slate-900">Product List</h3>
            <p class="mt-1 text-sm text-slate-500">All products registered in your inventory.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="ims-table block md:table">
                <thead class="hidden bg-slate-50 md:table-header-group">
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="block md:table-row-group">
                    @forelse ($products as $product)
                        @php
                            $cell = 'flex items-center justify-between gap-4 !py-2 before:text-xs before:text-slate-400 before:content-[attr(data-label)] md:table-cell md:!py-4 md:before:content-none';
                        @endphp
                        <tr class="block border-b border-slate-100 py-2 md:table-row md:py-0">
                            <td data-label="Product" class="{{ $cell }} font-semibold text-slate-900">{{ $product->name }}</td>
                            <td data-label="SKU" class="{{ $cell }} text-slate-600">{{ $product->sku }}</td>
                            <td data-label="Category" class="{{ $cell }} text-slate-400">—</td>
                            <td data-label="Price" class="{{ $cell }} text-slate-700">${{ number_format($product->price, 2) }}</td>
                            <td data-label="Stock" class="{{ $cell }} font-semibold">{{ $product->quantity }}</td>
                            <td data-label="Status" class="{{ $cell }}">
                                @if ($product->quantity == 0)
                                    <span class="whitespace-nowrap rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Out of Stock</span>
                                @elseif ($product->quantity <= 5)
                                    <span class="whitespace-nowrap rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">Low Stock</span>
                                @else
                                    <span class="whitespace-nowrap rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">In Stock</span>
                                @endif
                            </td>
                            <td class="block whitespace-nowrap text-right md:table-cell">
                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="ims-btn !px-3 !py-2 text-teal-700 hover:bg-teal-50">Edit</a>

                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline"
                                      data-confirm="Are you sure you want to delete this product?"
                                      onsubmit="return confirm('Are you sure you want to delete this product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ims-btn !px-3 !py-2 text-red-600 hover:bg-red-50">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr class="block md:table-row">
                            <td colspan="7" class="block !py-12 text-center md:table-cell">
                                <p class="font-semibold text-slate-700">No products available yet.</p>
                                <a href="{{ route('products.create') }}" class="ims-btn ims-btn-secondary mt-4">Add a product</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5">
            <p class="text-xs text-slate-500">Showing {{ $products->count() }} products</p>
            @if ($products instanceof \Illuminate\Contracts\Pagination\Paginator && $products->hasPages())
                <div class="mt-3">{{ $products->appends(request()->query())->links() }}</div>
            @endif
        </div>
    </div>

    @include('partials.confirm-delete')

@endsection
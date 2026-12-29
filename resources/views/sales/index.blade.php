
@extends('layouts.app')

@section('title', 'Sales | IMS')
@section('page-title', 'Sales Management')

@section('content')

<div class="space-y-6">

    @if(session('success'))
        <div class="rounded-lg bg-green-50 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg bg-red-50 p-4 text-red-700">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Statistics -->
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

        <div class="rounded-xl border border-gray-200 bg-white p-6">
            <p class="text-sm text-gray-500">Total Sales</p>
            <h2 class="mt-2 text-3xl font-bold text-gray-900">
                {{ $totalSales }}
            </h2>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6">
            <p class="text-sm text-gray-500">Total Revenue</p>
            <h2 class="mt-2 text-3xl font-bold text-gray-900">
                ${{ number_format($totalRevenue, 2) }}
            </h2>
        </div>

    </div>

    <!-- Create Sale -->
    <div class="rounded-xl border border-gray-200 bg-white p-6">

        <h2 class="mb-5 text-lg font-semibold text-gray-900">
            Create New Sale
        </h2>

        <form action="{{ route('sales.store') }}" method="POST" id="saleForm">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Customer *
                    </label>

                    <select
                        name="customer_id"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-teal-500 focus:outline-none"
                    >
                        <option value="">Select Customer</option>

                        @foreach($customers as $customer)
                            <option
                                value="{{ $customer->id }}"
                                {{ old('customer_id') == $customer->id ? 'selected' : '' }}
                            >
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>

                    @if($customers->isEmpty())
                        <p class="mt-1 text-sm text-red-600">
                            Add a customer before creating a sale.
                        </p>
                    @endif
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Sale Date *
                    </label>

                    <input
                        type="date"
                        name="sale_date"
                        value="{{ old('sale_date', date('Y-m-d')) }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-teal-500 focus:outline-none"
                    >
                </div>

                <div class="md:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Notes
                    </label>

                    <textarea
                        name="notes"
                        rows="2"
                        placeholder="Sale notes..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-teal-500 focus:outline-none"
                    >{{ old('notes') }}</textarea>
                </div>

            </div>

            <!-- Sale Items -->
            <div class="mt-7">

                <div class="mb-4 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-900">
                        Sale Items
                    </h3>

                    <button
                        type="button"
                        id="addItem"
                        class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-medium text-white hover:bg-teal-700"
                    >
                        + Add Product
                    </button>
                </div>

                <div id="itemsContainer" class="space-y-4">

                    <div class="sale-item rounded-lg border border-gray-200 p-4">

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">

                            <div>
                                <label class="mb-1 block text-sm text-gray-600">
                                    Product *
                                </label>

                                <select
                                    name="items[0][product_id]"
                                    required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2"
                                >
                                    <option value="">Select Product</option>

                                    @foreach($products as $product)
                                        <option
                                            value="{{ $product->id }}"
                                            data-price="{{ $product->price }}"
                                            data-stock="{{ $product->quantity }}"
                                        >
                                            {{ $product->name }} (Stock: {{ $product->quantity }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="mb-1 block text-sm text-gray-600">
                                    Quantity *
                                </label>

                                <input
                                    type="number"
                                    name="items[0][quantity]"
                                    min="1"
                                    value="1"
                                    required
                                    class="item-quantity w-full rounded-lg border border-gray-300 px-3 py-2"
                                >
                            </div>

                            <div>
                                <label class="mb-1 block text-sm text-gray-600">
                                    Unit Price *
                                </label>

                                <input
                                    type="number"
                                    name="items[0][unit_price]"
                                    min="0"
                                    step="0.01"
                                    value="0"
                                    required
                                    class="item-price w-full rounded-lg border border-gray-300 px-3 py-2"
                                >
                            </div>

                            <div>
                                <label class="mb-1 block text-sm text-gray-600">
                                    Subtotal
                                </label>

                                <div class="item-subtotal rounded-lg bg-gray-50 px-3 py-2 font-semibold">
                                    $0.00
                                </div>
                            </div>

                        </div>

                        <p class="stock-message mt-2 text-xs text-gray-500"></p>

                    </div>

                </div>

                <!-- Total -->
                <div class="mt-5 flex justify-end">
                    <div class="rounded-lg bg-gray-50 px-6 py-4 text-right">
                        <p class="text-sm text-gray-500">Sale Total</p>
                        <p id="saleTotal" class="text-2xl font-bold text-gray-900">
                            $0.00
                        </p>
                    </div>
                </div>

            </div>

            <div class="mt-6">
                <button
                    type="submit"
                    {{ $customers->isEmpty() || $products->isEmpty() ? 'disabled' : '' }}
                    class="rounded-lg bg-teal-600 px-6 py-2.5 font-medium text-white hover:bg-teal-700 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    Save Sale
                </button>
            </div>

        </form>
    </div>

    <!-- Sales History -->
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

        <div class="border-b border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900">
                Sales History
            </h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4 font-semibold">#</th>
                        <th class="px-6 py-4 font-semibold">Customer</th>
                        <th class="px-6 py-4 font-semibold">Date</th>
                        <th class="px-6 py-4 font-semibold">Items</th>
                        <th class="px-6 py-4 font-semibold">Total Amount</th>
                        <th class="px-6 py-4 text-right font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($sales as $sale)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4 text-gray-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $sale->customer->name ?? 'N/A' }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $sale->sale_date }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $sale->items->count() }} products
                            </td>

                            <td class="px-6 py-4 font-semibold text-gray-900">
                                ${{ number_format($sale->total_amount, 2) }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-3">

                                    <button
                                        type="button"
                                        onclick="document.getElementById('sale-{{ $sale->id }}').classList.toggle('hidden')"
                                        class="font-medium text-teal-600 hover:text-teal-800"
                                    >
                                        Details
                                    </button>

                                    <form
                                        action="{{ route('sales.destroy', $sale) }}"
                                        method="POST"
                                        onsubmit="return confirm('Delete this sale? The sold quantities will be restored to stock.')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="font-medium text-red-600 hover:text-red-800"
                                        >
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                        <!-- Sale Details -->
                        <tr id="sale-{{ $sale->id }}" class="hidden bg-gray-50">

                            <td colspan="6" class="px-6 py-5">

                                <h3 class="mb-3 font-semibold text-gray-800">
                                    Sale Details
                                </h3>

                                <p class="mb-3 text-sm text-gray-600">
                                    Notes: {{ $sale->notes ?? 'No notes' }}
                                </p>

                                <table class="w-full text-left text-sm">

                                    <thead class="text-gray-500">
                                        <tr>
                                            <th class="py-2">Product</th>
                                            <th class="py-2">Quantity</th>
                                            <th class="py-2">Unit Price</th>
                                            <th class="py-2">Subtotal</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($sale->items as $item)
                                            <tr class="border-t border-gray-200">

                                                <td class="py-2">
                                                    {{ $item->product->name ?? 'Deleted Product' }}
                                                </td>

                                                <td class="py-2">
                                                    {{ $item->quantity }}
                                                </td>

                                                <td class="py-2">
                                                    ${{ number_format($item->unit_price, 2) }}
                                                </td>

                                                <td class="py-2 font-medium">
                                                    ${{ number_format($item->subtotal, 2) }}
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>

                                </table>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                No sales found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

<!-- Sale Items JavaScript -->
<script>
    const itemsContainer = document.getElementById('itemsContainer');
    const addItemButton = document.getElementById('addItem');
    const saleTotal = document.getElementById('saleTotal');

    let itemIndex = 1;

    function calculateTotal() {
        let total = 0;

        document.querySelectorAll('.sale-item').forEach(row => {
            const quantity = Number(row.querySelector('.item-quantity').value) || 0;
            const price = Number(row.querySelector('.item-price').value) || 0;

            const subtotal = quantity * price;

            row.querySelector('.item-subtotal').textContent =
                '$' + subtotal.toFixed(2);

            total += subtotal;

            const select = row.querySelector('select');
            const option = select.options[select.selectedIndex];
            const stock = Number(option?.dataset.stock || 0);
            const message = row.querySelector('.stock-message');

            if (select.value) {
                if (quantity > stock) {
                    message.textContent = 'Insufficient stock. Available: ' + stock;
                    message.className = 'stock-message mt-2 text-xs text-red-600';
                } else {
                    message.textContent = 'Available stock: ' + stock;
                    message.className = 'stock-message mt-2 text-xs text-green-600';
                }
            } else {
                message.textContent = '';
            }
        });

        saleTotal.textContent = '$' + total.toFixed(2);
    }

    function addSaleItem() {
        const row = document.createElement('div');

        row.className = 'sale-item rounded-lg border border-gray-200 p-4';

        row.innerHTML = `
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">

                <div>
                    <label class="mb-1 block text-sm text-gray-600">Product *</label>

                    <select
                        name="items[${itemIndex}][product_id]"
                        required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2"
                    >
                        <option value="">Select Product</option>

                        @foreach($products as $product)
                            <option
                                value="{{ $product->id }}"
                                data-price="{{ $product->price }}"
                                data-stock="{{ $product->quantity }}"
                            >
                                {{ $product->name }} (Stock: {{ $product->quantity }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-sm text-gray-600">Quantity *</label>

                    <input
                        type="number"
                        name="items[${itemIndex}][quantity]"
                        min="1"
                        value="1"
                        required
                        class="item-quantity w-full rounded-lg border border-gray-300 px-3 py-2"
                    >
                </div>

                <div>
                    <label class="mb-1 block text-sm text-gray-600">Unit Price *</label>

                    <input
                        type="number"
                        name="items[${itemIndex}][unit_price]"
                        min="0"
                        step="0.01"
                        value="0"
                        required
                        class="item-price w-full rounded-lg border border-gray-300 px-3 py-2"
                    >
                </div>

                <div>
                    <label class="mb-1 block text-sm text-gray-600">Subtotal</label>

                    <div class="item-subtotal rounded-lg bg-gray-50 px-3 py-2 font-semibold">
                        $0.00
                    </div>

                    <button
                        type="button"
                        class="remove-item mt-2 text-sm font-medium text-red-600 hover:text-red-800"
                    >
                        Remove
                    </button>
                </div>

            </div>

            <p class="stock-message mt-2 text-xs text-gray-500"></p>
        `;

        itemsContainer.appendChild(row);
        itemIndex++;
    }

    addItemButton.addEventListener('click', addSaleItem);

    itemsContainer.addEventListener('input', calculateTotal);
    itemsContainer.addEventListener('change', function(event) {
        if (event.target.matches('select')) {
            const row = event.target.closest('.sale-item');
            const option = event.target.options[event.target.selectedIndex];

            if (option.value) {
                row.querySelector('.item-price').value = option.dataset.price || 0;
            }

            calculateTotal();
        }
    });

    itemsContainer.addEventListener('click', function(event) {
        if (event.target.classList.contains('remove-item')) {
            event.target.closest('.sale-item').remove();
            calculateTotal();
        }
    });

    calculateTotal();
</script>

@endsection

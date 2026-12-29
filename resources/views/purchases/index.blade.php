
@extends('layouts.app')

@section('title', 'Purchases | IMS')
@section('page-title', 'Purchases Management')

@section('content')

<div class="space-y-6">

    <!-- Success -->
    @if(session('success'))
        <div class="rounded-lg bg-green-50 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <!-- Errors -->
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
            <p class="text-sm text-gray-500">Total Purchases</p>
            <h2 class="mt-2 text-3xl font-bold text-gray-900">
                {{ $totalPurchases }}
            </h2>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6">
            <p class="text-sm text-gray-500">Total Purchase Amount</p>
            <h2 class="mt-2 text-3xl font-bold text-gray-900">
                ${{ number_format($totalAmount, 2) }}
            </h2>
        </div>

    </div>

    <!-- Add Purchase Form -->
    <div class="rounded-xl border border-gray-200 bg-white p-6">

        <h2 class="mb-5 text-lg font-semibold text-gray-900">
            Create New Purchase
        </h2>

        <form action="{{ route('purchases.store') }}" method="POST" id="purchaseForm">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Supplier *
                    </label>

                    <select
                        name="supplier_id"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-teal-500 focus:outline-none"
                    >
                        <option value="">Select Supplier</option>

                        @foreach($suppliers as $supplier)
                            <option
                                value="{{ $supplier->id }}"
                                {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}
                            >
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>

                    @if($suppliers->isEmpty())
                        <p class="mt-1 text-sm text-red-600">
                            Add a supplier before creating a purchase.
                        </p>
                    @endif
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Purchase Date *
                    </label>

                    <input
                        type="date"
                        name="purchase_date"
                        value="{{ old('purchase_date', date('Y-m-d')) }}"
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
                        placeholder="Purchase notes..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-teal-500 focus:outline-none"
                    >{{ old('notes') }}</textarea>
                </div>

            </div>

            <!-- Purchase Items -->
            <div class="mt-7">

                <div class="mb-4 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-900">
                        Purchase Items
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

                    <div class="purchase-item rounded-lg border border-gray-200 p-4">

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">

                            <div>
                                <label class="mb-1 block text-sm text-gray-600">
                                    Product *
                                </label>

                                <select
                                    name="items[0][product_id]"
                                    required
                                    class="product-select w-full rounded-lg border border-gray-300 px-3 py-2"
                                >
                                    <option value="">Select Product</option>

                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">
                                            {{ $product->name }} ({{ $product->sku }})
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
                                    Unit Cost *
                                </label>

                                <input
                                    type="number"
                                    name="items[0][unit_cost]"
                                    min="0"
                                    step="0.01"
                                    value="0"
                                    required
                                    class="item-cost w-full rounded-lg border border-gray-300 px-3 py-2"
                                >
                            </div>

                            <div>
                                <label class="mb-1 block text-sm text-gray-600">
                                    Subtotal
                                </label>

                                <div class="item-subtotal rounded-lg bg-gray-50 px-3 py-2 font-semibold text-gray-800">
                                    $0.00
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

                <!-- Total -->
                <div class="mt-5 flex justify-end">
                    <div class="rounded-lg bg-gray-50 px-6 py-4 text-right">
                        <p class="text-sm text-gray-500">Purchase Total</p>
                        <p id="purchaseTotal" class="text-2xl font-bold text-gray-900">
                            $0.00
                        </p>
                    </div>
                </div>

            </div>

            <div class="mt-6">
                <button
                    type="submit"
                    {{ $suppliers->isEmpty() || $products->isEmpty() ? 'disabled' : '' }}
                    class="rounded-lg bg-teal-600 px-6 py-2.5 font-medium text-white hover:bg-teal-700 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    Save Purchase
                </button>
            </div>

        </form>
    </div>

    <!-- Purchases Table -->
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

        <div class="border-b border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900">
                Purchase History
            </h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4 font-semibold">#</th>
                        <th class="px-6 py-4 font-semibold">Supplier</th>
                        <th class="px-6 py-4 font-semibold">Date</th>
                        <th class="px-6 py-4 font-semibold">Items</th>
                        <th class="px-6 py-4 font-semibold">Total Amount</th>
                        <th class="px-6 py-4 text-right font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($purchases as $purchase)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4 text-gray-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $purchase->supplier->name ?? 'N/A' }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $purchase->purchase_date }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $purchase->items->count() }} products
                            </td>

                            <td class="px-6 py-4 font-semibold text-gray-900">
                                ${{ number_format($purchase->total_amount, 2) }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-3">

                                    <button
                                        type="button"
                                        onclick="document.getElementById('purchase-{{ $purchase->id }}').classList.toggle('hidden')"
                                        class="font-medium text-teal-600 hover:text-teal-800"
                                    >
                                        Details
                                    </button>

                                    <form
                                        action="{{ route('purchases.destroy', $purchase) }}"
                                        method="POST"
                                        onsubmit="return confirm('Delete this purchase? The purchased quantities will be deducted from stock.')"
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

                        <!-- Purchase Details -->
                        <tr id="purchase-{{ $purchase->id }}" class="hidden bg-gray-50">

                            <td colspan="6" class="px-6 py-5">

                                <h3 class="mb-3 font-semibold text-gray-800">
                                    Purchase Details
                                </h3>

                                <p class="mb-3 text-sm text-gray-600">
                                    Notes: {{ $purchase->notes ?? 'No notes' }}
                                </p>

                                <table class="w-full text-left text-sm">

                                    <thead class="text-gray-500">
                                        <tr>
                                            <th class="py-2">Product</th>
                                            <th class="py-2">Quantity</th>
                                            <th class="py-2">Unit Cost</th>
                                            <th class="py-2">Subtotal</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($purchase->items as $item)
                                            <tr class="border-t border-gray-200">
                                                <td class="py-2">
                                                    {{ $item->product->name ?? 'Deleted Product' }}
                                                </td>
                                                <td class="py-2">
                                                    {{ $item->quantity }}
                                                </td>
                                                <td class="py-2">
                                                    ${{ number_format($item->unit_cost, 2) }}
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
                                No purchases found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

<!-- Purchase Items JavaScript -->
<script>
    const itemsContainer = document.getElementById('itemsContainer');
    const addItemButton = document.getElementById('addItem');
    const purchaseTotal = document.getElementById('purchaseTotal');

    let itemIndex = 1;

    function calculateTotal() {
        let total = 0;

        document.querySelectorAll('.purchase-item').forEach(row => {
            const quantity = Number(row.querySelector('.item-quantity').value) || 0;
            const cost = Number(row.querySelector('.item-cost').value) || 0;

            const subtotal = quantity * cost;

            row.querySelector('.item-subtotal').textContent =
                '$' + subtotal.toFixed(2);

            total += subtotal;
        });

        purchaseTotal.textContent = '$' + total.toFixed(2);
    }

    function addPurchaseItem() {
        const row = document.createElement('div');

        row.className = 'purchase-item rounded-lg border border-gray-200 p-4';

        row.innerHTML = `
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">

                <div>
                    <label class="mb-1 block text-sm text-gray-600">Product *</label>
                    <select
                        name="items[${itemIndex}][product_id]"
                        required
                        class="product-select w-full rounded-lg border border-gray-300 px-3 py-2"
                    >
                        <option value="">Select Product</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">
                                {{ $product->name }} ({{ $product->sku }})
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
                    <label class="mb-1 block text-sm text-gray-600">Unit Cost *</label>
                    <input
                        type="number"
                        name="items[${itemIndex}][unit_cost]"
                        min="0"
                        step="0.01"
                        value="0"
                        required
                        class="item-cost w-full rounded-lg border border-gray-300 px-3 py-2"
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
        `;

        itemsContainer.appendChild(row);
        itemIndex++;
    }

    addItemButton.addEventListener('click', addPurchaseItem);

    itemsContainer.addEventListener('input', calculateTotal);

    itemsContainer.addEventListener('click', function(event) {
        if (event.target.classList.contains('remove-item')) {
            event.target.closest('.purchase-item').remove();
            calculateTotal();
        }
    });

    calculateTotal();
</script>

@endsection

@extends('layouts.app')

@section('title', 'Purchases | IMS')
@section('page-title', 'Purchases Management')

@section('content')

    @php
        $oldItems = (array) (old('items') ?: [[]]);
        $nextIndex = max(array_map('intval', array_keys($oldItems))) + 1;
    @endphp

    @include('partials.flash')

    @if($errors->any())
        <div role="alert" class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-slate-900">Purchases</h1>
        <p class="mt-1 text-sm text-slate-500">Record stock received from your suppliers.</p>
    </div>

    <!-- Statistics -->
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="ims-card">
            <p class="text-sm text-slate-500">Total Purchases</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $totalPurchases }}</p>
        </div>
        <div class="ims-card">
            <p class="text-sm text-slate-500">Total Purchase Amount</p>
            <p class="mt-2 break-words text-3xl font-extrabold text-teal-700">${{ number_format($totalAmount, 2) }}</p>
        </div>
    </div>

    <!-- Add Purchase Form -->
    <div class="ims-card mb-6">
        <h2 class="mb-5 font-bold text-slate-900">Create New Purchase</h2>

        <form action="{{ route('purchases.store') }}" method="POST" id="purchaseForm">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label for="supplier_id" class="mb-2 block text-sm font-semibold">Supplier *</label>
                    <select id="supplier_id" name="supplier_id" required class="ims-input">
                        <option value="">Select Supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                    @if($suppliers->isEmpty())
                        <p class="mt-1 text-sm text-red-600">Add a supplier before creating a purchase.</p>
                    @endif
                </div>

                <div>
                    <label for="purchase_date" class="mb-2 block text-sm font-semibold">Purchase Date *</label>
                    <input type="date" id="purchase_date" name="purchase_date"
                           value="{{ old('purchase_date', date('Y-m-d')) }}" required class="ims-input">
                </div>

                <div class="md:col-span-2">
                    <label for="notes" class="mb-2 block text-sm font-semibold">Notes</label>
                    <textarea id="notes" name="notes" rows="2" placeholder="Purchase notes..." class="ims-input">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- Purchase Items -->
            <div class="mt-7">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h3 class="font-bold text-slate-900">Purchase Items</h3>
                    <button type="button" id="addItem" class="ims-btn ims-btn-secondary">+ Add Product</button>
                </div>

                <div id="itemsContainer" class="space-y-4">
                    @foreach($oldItems as $index => $item)
                        @include('purchases.item-row', ['index' => $index, 'item' => $item, 'removable' => ! $loop->first])
                    @endforeach
                </div>

                <template id="itemTemplate">
                    @include('purchases.item-row', ['index' => '__INDEX__', 'item' => [], 'removable' => true])
                </template>
            </div>

            <div class="mt-6 flex flex-col gap-4 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                <div aria-live="polite">
                    <p class="text-sm text-slate-500">Purchase Total</p>
                    <p id="purchaseTotal" class="text-3xl font-extrabold text-slate-900">$0.00</p>
                </div>
                <button type="submit" {{ $suppliers->isEmpty() || $products->isEmpty() ? 'disabled' : '' }}
                        class="ims-btn ims-btn-primary disabled:cursor-not-allowed disabled:opacity-50">
                    Save Purchase
                </button>
            </div>
        </form>
    </div>

    <!-- Purchases Table -->
    <div class="ims-card overflow-hidden !p-0">
        <div class="border-b border-slate-100 p-5">
            <h2 class="font-bold text-slate-900">Purchase History</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="ims-table block lg:table">
                <thead class="hidden bg-slate-50 lg:table-header-group">
                    <tr>
                        <th>#</th>
                        <th>Supplier</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total Amount</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="block lg:table-row-group">
                    @forelse($purchases as $purchase)
                        @php
                            $cell = 'flex justify-between gap-4 !py-2 before:text-xs before:text-slate-400 before:content-[attr(data-label)] lg:table-cell lg:!py-4 lg:before:content-none';
                        @endphp
                        <tr class="block border-b border-slate-100 py-2 lg:table-row lg:py-0">
                            <td data-label="#" class="{{ $cell }} text-slate-500">{{ $loop->iteration }}</td>
                            <td data-label="Supplier" class="{{ $cell }} font-semibold text-slate-900">{{ $purchase->supplier->name ?? 'N/A' }}</td>
                            <td data-label="Date" class="{{ $cell }} text-slate-600">{{ $purchase->purchase_date }}</td>
                            <td data-label="Items" class="{{ $cell }} text-slate-600">{{ $purchase->items->count() }} products</td>
                            <td data-label="Total Amount" class="{{ $cell }} font-bold text-slate-900">${{ number_format($purchase->total_amount, 2) }}</td>
                            <td class="block whitespace-nowrap text-right lg:table-cell">
                                <button type="button" aria-controls="purchase-{{ $purchase->id }}" aria-expanded="false"
                                        onclick="this.setAttribute('aria-expanded', !document.getElementById('purchase-{{ $purchase->id }}').classList.toggle('hidden'))"
                                        class="ims-btn !px-3 !py-2 text-teal-700 hover:bg-teal-50">Details</button>

                                <form action="{{ route('purchases.destroy', $purchase) }}" method="POST" class="inline"
                                      data-confirm="Delete this purchase? The purchased quantities will be deducted from stock."
                                      onsubmit="return confirm('Delete this purchase? The purchased quantities will be deducted from stock.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ims-btn !px-3 !py-2 text-red-600 hover:bg-red-50">Delete</button>
                                </form>
                            </td>
                        </tr>

                        <!-- Purchase Details -->
                        <tr id="purchase-{{ $purchase->id }}" class="ims-page hidden bg-slate-50 [&:not(.hidden)]:block lg:[&:not(.hidden)]:table-row">
                            <td colspan="6" class="block lg:table-cell">
                                <h3 class="mb-2 font-bold text-slate-800">Purchase Details</h3>
                                <p class="mb-3 text-slate-600">Notes: {{ $purchase->notes ?? 'No notes' }}</p>

                                <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
                                    <table class="ims-table">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Quantity</th>
                                                <th>Unit Cost</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($purchase->items as $item)
                                                <tr>
                                                    <td>{{ $item->product->name ?? 'Deleted Product' }}</td>
                                                    <td>{{ $item->quantity }}</td>
                                                    <td>${{ number_format($item->unit_cost, 2) }}</td>
                                                    <td class="font-semibold">${{ number_format($item->subtotal, 2) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="block lg:table-row">
                            <td colspan="6" class="block !py-12 text-center lg:table-cell">
                                <p class="font-semibold text-slate-700">No purchases found.</p>
                                <p class="mt-1 text-slate-500">Create your first purchase using the form.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('partials.confirm-delete')

<!-- Purchase Items JavaScript -->
<script>
    (() => {
        const itemsContainer = document.getElementById('itemsContainer');
        const template = document.getElementById('itemTemplate');
        const purchaseTotal = document.getElementById('purchaseTotal');
        let itemIndex = {{ $nextIndex }};

        function calculateTotal() {
            let total = 0;

            itemsContainer.querySelectorAll('.purchase-item').forEach((row) => {
                const quantity = Number(row.querySelector('.item-quantity').value) || 0;
                const cost = Number(row.querySelector('.item-cost').value) || 0;
                const subtotal = quantity * cost;

                row.querySelector('.item-subtotal').textContent = '$' + subtotal.toFixed(2);
                total += subtotal;
            });

            purchaseTotal.textContent = '$' + total.toFixed(2);
        }

        document.getElementById('addItem').addEventListener('click', () => {
            itemsContainer.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', itemIndex++));
            calculateTotal();
        });

        itemsContainer.addEventListener('input', calculateTotal);

        itemsContainer.addEventListener('click', (event) => {
            if (event.target.classList.contains('remove-item')) {
                event.target.closest('.purchase-item').remove();
                calculateTotal();
            }
        });

        calculateTotal();
    })();
</script>

@endsection
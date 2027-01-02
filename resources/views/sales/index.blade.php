@extends('layouts.app')

@section('title', 'Sales | IMS')
@section('page-title', 'Sales Management')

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
        <h1 class="text-2xl font-extrabold text-slate-900">Sales</h1>
        <p class="mt-1 text-sm text-slate-500">Record products sold to your customers.</p>
    </div>

    <!-- Statistics -->
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="ims-card">
            <p class="text-sm text-slate-500">Total Sales</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $totalSales }}</p>
        </div>
        <div class="ims-card">
            <p class="text-sm text-slate-500">Total Revenue</p>
            <p class="mt-2 break-words text-3xl font-extrabold text-teal-700">${{ number_format($totalRevenue, 2) }}</p>
        </div>
    </div>

    <!-- Add Sale Form -->
    <div class="ims-card mb-6">
        <h2 class="mb-5 font-bold text-slate-900">Create New Sale</h2>

        <form action="{{ route('sales.store') }}" method="POST" id="saleForm">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label for="customer_id" class="mb-2 block text-sm font-semibold">Customer *</label>
                    <select id="customer_id" name="customer_id" required class="ims-input">
                        <option value="">Select Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                    @if($customers->isEmpty())
                        <p class="mt-1 text-sm text-red-600">Add a customer before creating a sale.</p>
                    @endif
                </div>

                <div>
                    <label for="sale_date" class="mb-2 block text-sm font-semibold">Sale Date *</label>
                    <input type="date" id="sale_date" name="sale_date"
                           value="{{ old('sale_date', date('Y-m-d')) }}" required class="ims-input">
                </div>

                <div class="md:col-span-2">
                    <label for="notes" class="mb-2 block text-sm font-semibold">Notes</label>
                    <textarea id="notes" name="notes" rows="2" placeholder="Sale notes..." class="ims-input">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- Sale Items -->
            <div class="mt-7">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h3 class="font-bold text-slate-900">Sale Items</h3>
                    <button type="button" id="addItem" class="ims-btn ims-btn-secondary">+ Add Product</button>
                </div>

                <div id="itemsContainer" class="space-y-4">
                    @foreach($oldItems as $index => $item)
                        @include('sales.item-row', ['index' => $index, 'item' => $item, 'removable' => ! $loop->first])
                    @endforeach
                </div>

                <template id="itemTemplate">
                    @include('sales.item-row', ['index' => '__INDEX__', 'item' => [], 'removable' => true])
                </template>
            </div>

            <div class="mt-6 flex flex-col gap-4 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                <div aria-live="polite">
                    <p class="text-sm text-slate-500">Sale Total</p>
                    <p id="saleTotal" class="text-3xl font-extrabold text-slate-900">$0.00</p>
                </div>
                <button type="submit" {{ $customers->isEmpty() || $products->isEmpty() ? 'disabled' : '' }}
                        class="ims-btn ims-btn-primary disabled:cursor-not-allowed disabled:opacity-50">
                    Save Sale
                </button>
            </div>
        </form>
    </div>

    <!-- Sales Table -->
    <div class="ims-card overflow-hidden !p-0">
        <div class="border-b border-slate-100 p-5">
            <h2 class="font-bold text-slate-900">Sale History</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="ims-table block lg:table">
                <thead class="hidden bg-slate-50 lg:table-header-group">
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total Amount</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="block lg:table-row-group">
                    @forelse($sales as $sale)
                        @php
                            $cell = 'flex justify-between gap-4 !py-2 before:text-xs before:text-slate-400 before:content-[attr(data-label)] lg:table-cell lg:!py-4 lg:before:content-none';
                        @endphp
                        <tr class="block border-b border-slate-100 py-2 lg:table-row lg:py-0">
                            <td data-label="#" class="{{ $cell }} text-slate-500">{{ $loop->iteration }}</td>
                            <td data-label="Customer" class="{{ $cell }} font-semibold text-slate-900">{{ $sale->customer->name ?? 'N/A' }}</td>
                            <td data-label="Date" class="{{ $cell }} text-slate-600">{{ $sale->sale_date }}</td>
                            <td data-label="Items" class="{{ $cell }} text-slate-600">{{ $sale->items->count() }} products</td>
                            <td data-label="Total Amount" class="{{ $cell }} font-bold text-slate-900">${{ number_format($sale->total_amount, 2) }}</td>
                            <td class="block whitespace-nowrap text-right lg:table-cell">
                                <button type="button" aria-controls="sale-{{ $sale->id }}" aria-expanded="false"
                                        onclick="this.setAttribute('aria-expanded', !document.getElementById('sale-{{ $sale->id }}').classList.toggle('hidden'))"
                                        class="ims-btn !px-3 !py-2 text-teal-700 hover:bg-teal-50">Details</button>

                                <form action="{{ route('sales.destroy', $sale) }}" method="POST" class="inline"
                                      data-confirm="Delete this sale? The sold quantities will be restored to stock."
                                      onsubmit="return confirm('Delete this sale? The sold quantities will be restored to stock.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ims-btn !px-3 !py-2 text-red-600 hover:bg-red-50">Delete</button>
                                </form>
                            </td>
                        </tr>

                        <!-- Sale Details -->
                        <tr id="sale-{{ $sale->id }}" class="ims-page hidden bg-slate-50 [&:not(.hidden)]:block lg:[&:not(.hidden)]:table-row">
                            <td colspan="6" class="block lg:table-cell">
                                <h3 class="mb-2 font-bold text-slate-800">Sale Details</h3>
                                <p class="mb-3 text-slate-600">Notes: {{ $sale->notes ?? 'No notes' }}</p>

                                <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
                                    <table class="ims-table">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Quantity</th>
                                                <th>Unit Price</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($sale->items as $item)
                                                <tr>
                                                    <td>{{ $item->product->name ?? 'Deleted Product' }}</td>
                                                    <td>{{ $item->quantity }}</td>
                                                    <td>${{ number_format($item->unit_price, 2) }}</td>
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
                                <p class="font-semibold text-slate-700">No sales found.</p>
                                <p class="mt-1 text-slate-500">Create your first sale using the form.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('partials.confirm-delete')

<!-- Sale Items JavaScript -->
<script>
    (() => {
        const itemsContainer = document.getElementById('itemsContainer');
        const template = document.getElementById('itemTemplate');
        const saleTotal = document.getElementById('saleTotal');
        let itemIndex = {{ $nextIndex }};

        function calculateTotal() {
            let total = 0;

            itemsContainer.querySelectorAll('.sale-item').forEach((row) => {
                const quantity = Number(row.querySelector('.item-quantity').value) || 0;
                const price = Number(row.querySelector('.item-price').value) || 0;
                const subtotal = quantity * price;

                row.querySelector('.item-subtotal').textContent = '$' + subtotal.toFixed(2);
                total += subtotal;

                const select = row.querySelector('select');
                const stock = Number(select.options[select.selectedIndex]?.dataset.stock || 0);
                const message = row.querySelector('.stock-message');

                if (!select.value) {
                    message.textContent = '';
                } else if (quantity > stock) {
                    message.textContent = 'Insufficient stock. Available: ' + stock;
                    message.className = 'stock-message mt-2 text-xs font-semibold text-red-600';
                } else {
                    message.textContent = 'Available stock: ' + stock;
                    message.className = 'stock-message mt-2 text-xs text-emerald-700';
                }
            });

            saleTotal.textContent = '$' + total.toFixed(2);
        }

        document.getElementById('addItem').addEventListener('click', () => {
            itemsContainer.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', itemIndex++));
            calculateTotal();
        });

        itemsContainer.addEventListener('input', calculateTotal);

        itemsContainer.addEventListener('change', (event) => {
            if (!event.target.matches('select')) return;

            const option = event.target.options[event.target.selectedIndex];
            if (option.value) {
                event.target.closest('.sale-item').querySelector('.item-price').value = option.dataset.price || 0;
            }
            calculateTotal();
        });

        itemsContainer.addEventListener('click', (event) => {
            if (event.target.classList.contains('remove-item')) {
                event.target.closest('.sale-item').remove();
                calculateTotal();
            }
        });

        calculateTotal();
    })();
</script>

@endsection
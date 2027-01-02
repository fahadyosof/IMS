<div class="sale-item ims-page rounded-2xl border border-slate-200 bg-slate-50/60 p-4">
    <div class="grid grid-cols-1 items-start gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div>
            <label for="items-{{ $index }}-product" class="mb-2 block text-sm font-semibold">Product *</label>
            <select id="items-{{ $index }}-product" name="items[{{ $index }}][product_id]" required class="product-select ims-input">
                <option value="">Select Product</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-stock="{{ $product->quantity }}" @selected(($item['product_id'] ?? null) == $product->id)>
                        {{ $product->name }} (Stock: {{ $product->quantity }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="items-{{ $index }}-quantity" class="mb-2 block text-sm font-semibold">Quantity *</label>
            <input type="number" id="items-{{ $index }}-quantity" name="items[{{ $index }}][quantity]"
                   min="1" value="{{ $item['quantity'] ?? 1 }}" required class="item-quantity ims-input">
        </div>

        <div>
            <label for="items-{{ $index }}-price" class="mb-2 block text-sm font-semibold">Unit Price *</label>
            <input type="number" id="items-{{ $index }}-price" name="items[{{ $index }}][unit_price]"
                   min="0" step="0.01" value="{{ $item['unit_price'] ?? 0 }}" required class="item-price ims-input">
        </div>

        <div>
            <p class="mb-2 text-sm font-semibold">Subtotal</p>
            <div class="item-subtotal rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-slate-800">$0.00</div>
            @if ($removable)
                <button type="button" class="remove-item mt-2 text-sm font-semibold text-red-600 hover:text-red-800">Remove</button>
            @endif
        </div>
    </div>
    <p class="stock-message mt-2 text-xs text-slate-500" aria-live="polite"></p>
</div>
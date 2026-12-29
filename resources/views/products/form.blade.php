
@php
    $editing = isset($product);
@endphp

@if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-sm">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div>
    <label class="block text-sm font-medium mb-2">Product Name</label>
    <input type="text" name="name"
           value="{{ old('name', $product->name ?? '') }}"
           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm"
           required>
</div>

<div>
    <label class="block text-sm font-medium mb-2">SKU</label>
    <input type="text" name="sku"
           value="{{ old('sku', $product->sku ?? '') }}"
           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm"
           required>
</div>

<div>
    <label class="block text-sm font-medium mb-2">Description</label>
    <textarea name="description" rows="3"
              class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-medium mb-2">Price</label>
        <input type="number" name="price" step="0.01" min="0"
               value="{{ old('price', $product->price ?? '') }}"
               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm"
               required>
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Quantity</label>
        <input type="number" name="quantity" min="0"
               value="{{ old('quantity', $product->quantity ?? 0) }}"
               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm"
               required>
    </div>
</div>

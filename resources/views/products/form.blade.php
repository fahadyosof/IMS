@php
    $editing = isset($product);
@endphp

@if ($errors->any())
    <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div>
    <label for="name" class="mb-2 block text-sm font-semibold">Product Name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}"
           class="ims-input @error('name') !border-red-500 @enderror" required>
</div>

<div>
    <label for="sku" class="mb-2 block text-sm font-semibold">SKU</label>
    <input type="text" id="sku" name="sku" value="{{ old('sku', $product->sku ?? '') }}"
           class="ims-input @error('sku') !border-red-500 @enderror" required>
</div>

<div>
    <label for="description" class="mb-2 block text-sm font-semibold">Description</label>
    <textarea id="description" name="description" rows="3"
              class="ims-input @error('description') !border-red-500 @enderror">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <div>
        <label for="price" class="mb-2 block text-sm font-semibold">Price</label>
        <input type="number" id="price" name="price" step="0.01" min="0" value="{{ old('price', $product->price ?? '') }}"
               class="ims-input @error('price') !border-red-500 @enderror" required>
    </div>

    <div>
        <label for="quantity" class="mb-2 block text-sm font-semibold">Quantity</label>
        <input type="number" id="quantity" name="quantity" min="0" value="{{ old('quantity', $product->quantity ?? 0) }}"
               class="ims-input @error('quantity') !border-red-500 @enderror" required>
    </div>
</div>
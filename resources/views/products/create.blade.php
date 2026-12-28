<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <div class="max-w-xl mx-auto mt-10 bg-white p-8 rounded-lg shadow">

        <h1 class="text-2xl font-bold mb-6">Add New Product</h1>

        <form action="{{ route('products.store') }}" method="POST">

            @csrf

            <div class="mb-4">
                <label class="block mb-2 font-semibold">Product Name</label>
                <input type="text" name="name"
                    class="w-full border rounded p-2"
                    placeholder="Enter product name">

                @error('name')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold">Description</label>
                <textarea name="description"
                    class="w-full border rounded p-2"
                    placeholder="Enter description"></textarea>
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold">Price</label>
                <input type="number" step="0.01" name="price"
                    class="w-full border rounded p-2"
                    placeholder="Enter price">

                @error('price')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-semibold">Stock</label>
                <input type="number" name="stock"
                    class="w-full border rounded p-2"
                    placeholder="Enter stock">

                @error('stock')
                    <p class="text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Save Product
            </button>

            <a href="{{ route('products.index') }}"
                class="ml-3 text-gray-600">
                Cancel
            </a>

        </form>

    </div>

</body>
</html>
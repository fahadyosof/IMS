<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <div class="max-w-6xl mx-auto mt-10">
  <form action="{{ route('products.index') }}" method="GET"
                class="flex gap-2 mb-6">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search product..."
                    class="border rounded-lg px-4 py-2 w-80">

                <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                    Search
                </button>

                <a href="{{ route('products.index') }}"
                    class="bg-gray-500 text-white px-5 py-2 rounded-lg">
                    Reset
                </a>

            </form>
        <div class="flex justify-between items-center mb-6">
           
            <h1 class="text-3xl font-bold">Products Management</h1>

            <a href="{{ route('products.create') }}"
                class="bg-blue-600 text-white px-5 py-2 rounded">
                + Add Product
            </a>
        </div>

        @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-5">
            {{ session('success') }}
        </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-hidden">

            <table class="w-full text-left">

                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">Name</th>
                        <th class="p-4">Description</th>
                        <th class="p-4">Price</th>
                        <th class="p-4">Stock</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                    <tr class="border-t">

                        <td class="p-4">{{ $product->id }}</td>

                        <td class="p-4">{{ $product->name }}</td>

                        <td class="p-4">{{ $product->description }}</td>

                        <td class="p-4">${{ number_format($product->price, 2) }}</td>

                        <td class="p-4">{{ $product->stock }}</td>
                        <td class="p-4">

                            <a href="{{ route('products.edit', $product->id) }}"
                                class="bg-yellow-500 text-white px-3 py-2 rounded">
                                Edit
                            </a>

                            <form action="{{ route('products.destroy', $product->id) }}"
                                method="POST"
                                class="inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this product?')"
                                    class="bg-red-600 text-white px-3 py-2 ml-4 rounded">
                                    Delete
                                </button>

                            </form>

                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="p-6 text-center text-gray-500">
                            No products found.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</body>

</html>
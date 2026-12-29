
@extends('layouts.app')

@section('title', 'Categories | IMS')
@section('page-title', 'Categories')

@section('content')

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-6">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Categories</h1>
            <p class="text-sm text-slate-500 mt-1">
                Organize and manage product categories.
            </p>
        </div>
    </div>

    <!-- Statistics -->
    <div class="bg-white border border-slate-200 rounded-2xl p-5 mb-8">
        <p class="text-sm text-slate-500">Total Categories</p>
        <h2 class="text-2xl font-bold mt-2">{{ $totalCategories }}</h2>
    </div>

    <!-- Add / Edit Category -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 mb-6">

        <h3 class="font-bold text-slate-900 mb-5">
            {{ $editingCategory ? 'Edit Category' : 'Add New Category' }}
        </h3>

        <form
            action="{{ $editingCategory
                ? route('categories.update', $editingCategory->id)
                : route('categories.store') }}"
            method="POST"
            class="space-y-4">

            @csrf

            @if ($editingCategory)
                @method('PUT')
            @endif

            <div>
                <label class="block text-sm font-medium mb-2">Category Name</label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $editingCategory->name ?? '') }}"
                    placeholder="Enter category name"
                    class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:border-teal-500 outline-none"
                    required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Description</label>

                <textarea
                    name="description"
                    rows="3"
                    placeholder="Enter category description"
                    class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:border-teal-500 outline-none">{{ old('description', $editingCategory->description ?? '') }}</textarea>
            </div>

            <div class="flex gap-3 justify-end">

                @if ($editingCategory)
                    <a href="{{ route('categories.index') }}"
                       class="border border-slate-200 px-5 py-3 rounded-xl text-sm">
                        Cancel
                    </a>
                @endif

                <button type="submit"
                        class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-xl text-sm font-semibold">
                    {{ $editingCategory ? 'Update Category' : 'Save Category' }}
                </button>

            </div>

        </form>
    </div>

    <!-- Search -->
    <form action="{{ route('categories.index') }}" method="GET"
          class="bg-white border border-slate-200 rounded-2xl p-5 mb-6">

        <div class="flex flex-col sm:flex-row gap-4">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search categories..."
                class="flex-1 border border-slate-200 rounded-xl px-4 py-3 text-sm outline-none focus:border-teal-500">

            <button type="submit"
                    class="bg-slate-900 text-white px-6 py-3 rounded-xl text-sm">
                Search
            </button>

            <a href="{{ route('categories.index') }}"
               class="border border-slate-200 px-6 py-3 rounded-xl text-sm text-center">
                Reset
            </a>

        </div>
    </form>

    <!-- Categories Table -->
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

        <div class="p-6 border-b border-slate-100">
            <h3 class="font-bold text-slate-900">Category List</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead class="bg-slate-50">
                    <tr class="text-xs uppercase text-slate-400">
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Description</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($categories as $category)

                        <tr class="border-t border-slate-100 hover:bg-slate-50">

                            <td class="px-6 py-4 font-medium text-slate-800">
                                {{ $category->name }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-500">
                                {{ $category->description ?: 'No description' }}
                            </td>

                            <td class="px-6 py-4 text-right whitespace-nowrap">

                                <a href="{{ route('categories.index', ['edit' => $category->id]) }}"
                                   class="text-teal-600 hover:text-teal-800 text-sm font-medium mr-3">
                                    Edit
                                </a>

                                <form action="{{ route('categories.destroy', $category->id) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Delete this category?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800 text-sm font-medium">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center text-sm text-slate-400">
                                No categories available.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="p-5 border-t border-slate-100">
            <p class="text-xs text-slate-400">
                Showing {{ $categories->count() }} categories
            </p>
        </div>

    </div>

@endsection

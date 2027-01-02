@extends('layouts.app')

@section('title', 'Categories | IMS')
@section('page-title', 'Categories')

@section('content')

    @include('partials.flash')

    @if ($errors->any())
        <div role="alert" class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Categories</h1>
            <p class="mt-1 text-sm text-slate-500">Organize and manage product categories.</p>
        </div>

        <div class="ims-card flex items-center gap-4 !px-5 !py-3">
            <p class="text-sm text-slate-500">Total Categories</p>
            <p class="text-2xl font-extrabold text-teal-700">{{ $totalCategories }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3">

        <!-- Add / Edit Category -->
        <div class="ims-card xl:sticky xl:top-28 {{ $editingCategory ? '!border-amber-400 ring-4 ring-amber-100' : '' }}">
            <h3 class="mb-5 font-bold text-slate-900">{{ $editingCategory ? 'Edit Category' : 'Add New Category' }}</h3>

            <form action="{{ $editingCategory ? route('categories.update', $editingCategory->id) : route('categories.store') }}"
                  method="POST" class="space-y-4">
                @csrf

                @if ($editingCategory)
                    @method('PUT')
                @endif

                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold">Category Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $editingCategory->name ?? '') }}"
                           placeholder="Enter category name" class="ims-input @error('name') !border-red-500 @enderror" required>
                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm font-semibold">Description</label>
                    <textarea id="description" name="description" rows="3" placeholder="Enter category description"
                              class="ims-input @error('description') !border-red-500 @enderror">{{ old('description', $editingCategory->description ?? '') }}</textarea>
                </div>

                <div class="flex justify-end gap-3">
                    @if ($editingCategory)
                        <a href="{{ route('categories.index') }}" class="ims-btn ims-btn-secondary">Cancel</a>
                    @endif
                    <button type="submit" class="ims-btn ims-btn-primary">
                        {{ $editingCategory ? 'Update Category' : 'Save Category' }}
                    </button>
                </div>
            </form>
        </div>

        <div class="min-w-0 space-y-6 xl:col-span-2">

            <!-- Search -->
            <form action="{{ route('categories.index') }}" method="GET" class="ims-card flex flex-col gap-3 sm:flex-row">
                <input type="search" name="search" value="{{ request('search') }}" aria-label="Search categories"
                       placeholder="Search categories..." class="ims-input sm:flex-1">
                <button type="submit" class="ims-btn ims-btn-primary">Search</button>
                <a href="{{ route('categories.index') }}" class="ims-btn ims-btn-secondary">Reset</a>
            </form>

            <!-- Categories Table -->
            <div class="ims-card overflow-hidden !p-0">
                <div class="border-b border-slate-100 p-5">
                    <h3 class="font-bold text-slate-900">Category List</h3>
                </div>

                <table class="ims-table block md:table">
                    <thead class="hidden bg-slate-50 md:table-header-group">
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="block md:table-row-group">
                        @forelse ($categories as $category)
                            <tr class="block border-b border-slate-100 py-2 md:table-row md:py-0">
                                <td class="block break-words !py-2 font-semibold text-slate-900 md:table-cell md:!py-4">{{ $category->name }}</td>
                                <td class="block break-words !py-2 text-slate-500 md:table-cell md:!py-4">{{ $category->description ?: 'No description' }}</td>
                                <td class="block whitespace-nowrap text-right md:table-cell">
                                    <a href="{{ route('categories.index', ['edit' => $category->id]) }}"
                                       class="ims-btn !px-3 !py-2 text-teal-700 hover:bg-teal-50">Edit</a>

                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline"
                                          data-confirm="Delete this category?"
                                          onsubmit="return confirm('Delete this category?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ims-btn !px-3 !py-2 text-red-600 hover:bg-red-50">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr class="block md:table-row">
                                <td colspan="3" class="block !py-12 text-center md:table-cell">
                                    <p class="font-semibold text-slate-700">No categories available.</p>
                                    <p class="mt-1 text-slate-500">
                                        {{ request('search') ? 'Try another search, or select Reset.' : 'Add your first category using the form.' }}
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <p class="p-5 text-xs text-slate-500">Showing {{ $categories->count() }} categories</p>
            </div>
        </div>
    </div>

    @include('partials.confirm-delete')

@endsection
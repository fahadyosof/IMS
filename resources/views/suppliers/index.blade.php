
@extends('layouts.app')

@section('title', 'Suppliers | IMS')
@section('page-title', 'Suppliers Management')

@section('content')

<div class="space-y-6">

    @if(session('success'))
        <div class="rounded-lg bg-green-50 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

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
    <div class="rounded-xl border border-gray-200 bg-white p-6">
        <p class="text-sm text-gray-500">Total Suppliers</p>
        <h2 class="mt-2 text-3xl font-bold text-gray-900">
            {{ $totalSuppliers }}
        </h2>
    </div>

    <!-- Create / Edit Form -->
    <div class="rounded-xl border border-gray-200 bg-white p-6">

        <h2 class="mb-5 text-lg font-semibold text-gray-900">
            {{ $editingSupplier ? 'Edit Supplier' : 'Add New Supplier' }}
        </h2>

        <form
            action="{{ $editingSupplier
                ? route('suppliers.update', $editingSupplier)
                : route('suppliers.store') }}"
            method="POST"
            class="space-y-4"
        >
            @csrf

            @if($editingSupplier)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Supplier Name *
                    </label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $editingSupplier?->name) }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-teal-500 focus:outline-none"
                        placeholder="Enter supplier name"
                    >
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Email
                    </label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $editingSupplier?->email) }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-teal-500 focus:outline-none"
                        placeholder="Enter email"
                    >
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Phone
                    </label>
                    <input
                        type="text"
                        name="phone"
                        value="{{ old('phone', $editingSupplier?->phone) }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-teal-500 focus:outline-none"
                        placeholder="Enter phone number"
                    >
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Address
                    </label>
                    <input
                        type="text"
                        name="address"
                        value="{{ old('address', $editingSupplier?->address) }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-teal-500 focus:outline-none"
                        placeholder="Enter address"
                    >
                </div>

            </div>

            <div class="flex gap-3">
                <button
                    type="submit"
                    class="rounded-lg bg-teal-600 px-5 py-2.5 font-medium text-white hover:bg-teal-700"
                >
                    {{ $editingSupplier ? 'Update Supplier' : 'Add Supplier' }}
                </button>

                @if($editingSupplier)
                    <a
                        href="{{ route('suppliers.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-gray-700 hover:bg-gray-50"
                    >
                        Cancel
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Suppliers Table -->
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

        <div class="flex flex-col justify-between gap-4 border-b border-gray-200 p-6 md:flex-row md:items-center">
            <h2 class="text-lg font-semibold text-gray-900">
                All Suppliers
            </h2>

            <form method="GET" action="{{ route('suppliers.index') }}">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search suppliers..."
                    class="rounded-lg border border-gray-300 px-4 py-2 focus:border-teal-500 focus:outline-none"
                >
                <button
                    type="submit"
                    class="ml-2 rounded-lg bg-gray-800 px-4 py-2 text-white hover:bg-gray-700"
                >
                    Search
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4 font-semibold">#</th>
                        <th class="px-6 py-4 font-semibold">Name</th>
                        <th class="px-6 py-4 font-semibold">Email</th>
                        <th class="px-6 py-4 font-semibold">Phone</th>
                        <th class="px-6 py-4 font-semibold">Address</th>
                        <th class="px-6 py-4 text-right font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($suppliers as $supplier)
                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4 text-gray-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $supplier->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $supplier->email ?? '—' }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $supplier->phone ?? '—' }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $supplier->address ?? '—' }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-3">

                                    <a
                                        href="{{ route('suppliers.index', ['edit' => $supplier->id]) }}"
                                        class="font-medium text-teal-600 hover:text-teal-800"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('suppliers.destroy', $supplier) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this supplier?')"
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
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                No suppliers found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection

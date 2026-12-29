
@extends('layouts.app')

@section('title', 'Customers | IMS')
@section('page-title', 'Customers Management')

@section('content')

<div class="space-y-6">

    <!-- Success Message -->
    @if(session('success'))
        <div class="rounded-lg bg-green-50 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <!-- Validation Errors -->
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
        <p class="text-sm text-gray-500">Total Customers</p>
        <h2 class="mt-2 text-3xl font-bold text-gray-900">
            {{ $totalCustomers }}
        </h2>
    </div>

    <!-- Add / Edit Customer -->
    <div class="rounded-xl border border-gray-200 bg-white p-6">

        <h2 class="mb-5 text-lg font-semibold text-gray-900">
            {{ $editingCustomer ? 'Edit Customer' : 'Add New Customer' }}
        </h2>

        <form
            action="{{ $editingCustomer
                ? route('customers.update', $editingCustomer)
                : route('customers.store') }}"
            method="POST"
            class="space-y-4"
        >
            @csrf

            @if($editingCustomer)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Customer Name *
                    </label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $editingCustomer?->name) }}"
                        required
                        placeholder="Enter customer name"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-teal-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Email *
                    </label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $editingCustomer?->email) }}"
                        required
                        placeholder="Enter email"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-teal-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Phone
                    </label>
                    <input
                        type="text"
                        name="phone"
                        value="{{ old('phone', $editingCustomer?->phone) }}"
                        placeholder="Enter phone number"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-teal-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Address
                    </label>
                    <input
                        type="text"
                        name="address"
                        value="{{ old('address', $editingCustomer?->address) }}"
                        placeholder="Enter address"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-teal-500 focus:outline-none"
                    >
                </div>

            </div>

            <div class="flex gap-3">

                <button
                    type="submit"
                    class="rounded-lg bg-teal-600 px-5 py-2.5 font-medium text-white hover:bg-teal-700"
                >
                    {{ $editingCustomer ? 'Update Customer' : 'Add Customer' }}
                </button>

                @if($editingCustomer)
                    <a
                        href="{{ route('customers.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-gray-700 hover:bg-gray-50"
                    >
                        Cancel
                    </a>
                @endif

            </div>
        </form>
    </div>

    <!-- Customers Table -->
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

        <div class="flex flex-col justify-between gap-4 border-b border-gray-200 p-6 md:flex-row md:items-center">

            <h2 class="text-lg font-semibold text-gray-900">
                All Customers
            </h2>

            <form method="GET" action="{{ route('customers.index') }}">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search customers..."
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

                    @forelse($customers as $customer)
                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4 text-gray-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $customer->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $customer->email }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $customer->phone ?? '—' }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $customer->address ?? '—' }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-3">

                                    <a
                                        href="{{ route('customers.index', ['edit' => $customer->id]) }}"
                                        class="font-medium text-teal-600 hover:text-teal-800"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('customers.destroy', $customer) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this customer?')"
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
                                No customers found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>
    </div>

</div>

@endsection

@extends('layouts.app')

@section('title', 'Customers | IMS')
@section('page-title', 'Customers Management')

@section('content')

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

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Customers</h1>
            <p class="mt-1 text-sm text-slate-500">Manage your customers and their contact details.</p>
        </div>

        <div class="ims-card flex items-center gap-4 !px-5 !py-3">
            <p class="text-sm text-slate-500">Total Customers</p>
            <p class="text-2xl font-extrabold text-teal-700">{{ $totalCustomers }}</p>
        </div>
    </div>

    <!-- Create / Edit Form -->
    <div class="ims-card mb-6 {{ $editingCustomer ? '!border-amber-400 ring-4 ring-amber-100' : '' }}">
        <h2 class="mb-5 font-bold text-slate-900">{{ $editingCustomer ? 'Edit Customer' : 'Add New Customer' }}</h2>

        <form action="{{ $editingCustomer ? route('customers.update', $editingCustomer) : route('customers.store') }}"
              method="POST" class="space-y-5">
            @csrf

            @if($editingCustomer)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                @foreach ([
                    ['name', 'Customer Name *', 'text', 'Enter customer name'],
                    ['email', 'Email *', 'email', 'Enter email'],
                    ['phone', 'Phone', 'text', 'Enter phone number'],
                    ['address', 'Address', 'text', 'Enter address'],
                ] as [$field, $label, $type, $placeholder])
                    <div>
                        <label for="{{ $field }}" class="mb-2 block text-sm font-semibold">{{ $label }}</label>
                        <input type="{{ $type }}" id="{{ $field }}" name="{{ $field }}"
                               value="{{ old($field, $editingCustomer?->{$field}) }}"
                               placeholder="{{ $placeholder }}" @required(in_array($field, ['name', 'email']))
                               class="ims-input {{ $errors->has($field) ? '!border-red-500' : '' }}">
                    </div>
                @endforeach
            </div>

            <div class="flex justify-end gap-3">
                @if($editingCustomer)
                    <a href="{{ route('customers.index') }}" class="ims-btn ims-btn-secondary">Cancel</a>
                @endif
                <button type="submit" class="ims-btn ims-btn-primary">
                    {{ $editingCustomer ? 'Update Customer' : 'Add Customer' }}
                </button>
            </div>
        </form>
    </div>

    <!-- Customers Table -->
    <div class="ims-card overflow-hidden !p-0">

        <div class="flex flex-col justify-between gap-4 border-b border-slate-100 p-5 lg:flex-row lg:items-center">
            <h2 class="font-bold text-slate-900">All Customers</h2>

            <form method="GET" action="{{ route('customers.index') }}" class="flex flex-col gap-2 sm:flex-row">
                <input type="search" name="search" value="{{ request('search') }}" aria-label="Search customers"
                       placeholder="Search customers..." class="ims-input sm:w-72">
                <button type="submit" class="ims-btn ims-btn-primary">Search</button>
                @if (request('search'))
                    <a href="{{ route('customers.index') }}" class="ims-btn ims-btn-secondary">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="ims-table block lg:table">
                <thead class="hidden bg-slate-50 lg:table-header-group">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="block lg:table-row-group">
                    @forelse($customers as $customer)
                        @php
                            $cell = 'flex items-start justify-between gap-4 break-words !py-2 before:text-xs before:text-slate-400 before:content-[attr(data-label)] lg:table-cell lg:!py-4 lg:before:content-none';
                        @endphp
                        <tr class="block border-b border-slate-100 py-2 lg:table-row lg:py-0">
                            <td data-label="#" class="{{ $cell }} text-slate-500">{{ $loop->iteration }}</td>
                            <td data-label="Name" class="{{ $cell }} font-semibold text-slate-900">{{ $customer->name }}</td>
                            <td data-label="Email" class="{{ $cell }} break-all text-slate-600">{{ $customer->email ?? '—' }}</td>
                            <td data-label="Phone" class="{{ $cell }} text-slate-600">{{ $customer->phone ?? '—' }}</td>
                            <td data-label="Address" class="{{ $cell }} text-slate-600">{{ $customer->address ?? '—' }}</td>
                            <td class="block whitespace-nowrap text-right lg:table-cell">
                                <a href="{{ route('customers.index', ['edit' => $customer->id]) }}"
                                   class="ims-btn !px-3 !py-2 text-teal-700 hover:bg-teal-50">Edit</a>

                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline"
                                      data-confirm="Are you sure you want to delete this customer?"
                                      onsubmit="return confirm('Are you sure you want to delete this customer?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ims-btn !px-3 !py-2 text-red-600 hover:bg-red-50">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr class="block lg:table-row">
                            <td colspan="6" class="block !py-12 text-center lg:table-cell">
                                <p class="font-semibold text-slate-700">No customers found.</p>
                                <p class="mt-1 text-slate-500">
                                    {{ request('search') ? 'Try another search, or select Reset.' : 'Add your first customer using the form.' }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('partials.confirm-delete')

@endsection
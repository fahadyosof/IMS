
@extends('layouts.app')

@section('title', 'Edit Product | IMS')
@section('page-title', 'Edit Product')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Edit Product</h1>
        <p class="text-sm text-slate-500 mt-1">Update product information.</p>
    </div>

    <form action="{{ route('products.update', $product->id) }}" method="POST"
          class="bg-white border border-slate-200 rounded-2xl p-6 space-y-5">

        @csrf
        @method('PUT')

        @include('products.form')

        <div class="flex justify-end gap-3">
            <a href="{{ route('products.index') }}"
               class="px-5 py-3 rounded-xl border border-slate-200 text-sm">
                Cancel
            </a>

            <button type="submit"
                    class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-xl text-sm font-semibold">
                Update Product
            </button>
        </div>

    </form>

</div>

@endsection

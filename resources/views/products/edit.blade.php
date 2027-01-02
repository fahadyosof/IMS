@extends('layouts.app')

@section('title', 'Edit Product | IMS')
@section('page-title', 'Edit Product')

@section('content')

<div class="mx-auto max-w-3xl">

    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-slate-900">Edit Product</h1>
        <p class="mt-1 text-sm text-slate-500">Update product information.</p>
    </div>

    <form action="{{ route('products.update', $product->id) }}" method="POST" class="ims-card space-y-5">
        @csrf
        @method('PUT')

        @include('products.form')

        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('products.index') }}" class="ims-btn ims-btn-secondary">Cancel</a>
            <button type="submit" class="ims-btn ims-btn-primary">Update Product</button>
        </div>
    </form>

</div>

@endsection
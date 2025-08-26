<!-- resources/views/products/edit.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Product</h2>
    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Product Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ $product->name }}" required>
        </div>

        <div class="mb-3">
            <label for="keyword" class="form-label">Keyword</label>
            <input type="text" class="form-control" id="keyword" name="keyword" value="{{ $product->keyword }}" required>
        </div>

        <div class="mb-3">
            <label for="link" class="form-label">Product Link</label>
            <input type="url" class="form-control" id="link" name="link" value="{{ $product->link }}" required>
        </div>

        <div class="mb-3">
            <label for="sold_by" class="form-label">Sold By</label>
            <input type="text" class="form-control" id="sold_by" name="sold_by" value="{{ $product->sold_by }}" required>
        </div>

   

        <div class="mb-3">
            <label for="market" class="form-label">Market</label>
            <select class="form-control" id="market" name="market" required>
                <option value="" disabled>Select Market</option>
                <option value="USA" {{ $product->market == 'USA' ? 'selected' : '' }}>USA</option>
                <option value="UK" {{ $product->market == 'UK' ? 'selected' : '' }}>UK</option>
                <option value="Canada" {{ $product->market == 'Canada' ? 'selected' : '' }}>Canada</option>
                <option value="Italy" {{ $product->market == 'Italy' ? 'selected' : '' }}>Italy</option>
            </select>
        </div>


        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description">{{ $product->description }}</textarea>
        </div>

        <div class="mb-3">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" class="form-control" id="quantity" name="quantity" value="{{ $product->quantity }}" required>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Product Image</label>

            <!-- Show Existing Image If Available -->
            @if (!empty($product->image))
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image" width="150">
                </div>
            @endif

            <!-- File Input -->
            <input type="file" class="form-control" id="image" name="image">
        </div>


        <button type="submit" class="btn btn-primary">Update Product</button>
    </form>

    <hr>

    <!-- Product Status Toggle Button -->
    {{-- <form action="{{ route('products.toggleStatus', $product->id) }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-{{ $product->status === 'active' ? 'danger' : 'success' }}">
            {{ $product->status === 'active' ? 'Deactivate Product' : 'Activate Product' }}
        </button>
    </form> --}}
</div>
@endsection

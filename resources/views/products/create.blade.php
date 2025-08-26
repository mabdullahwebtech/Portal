@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Add New Product</h1>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div>
                <label for="name">Product Name</label>
                <input type="text" name="name" id="name" required>
            </div>

            <div>
                <label for="description">Product Description</label>
                <textarea name="description" id="description" required></textarea>
            </div>

            <div>
                <label for="price">Product Price</label>
                <input type="number" name="price" id="price" required>
            </div>

            <div>
                <label for="image">Product Image</label>
                <input type="file" name="image" id="image" required>
            </div>

            <button type="submit">Add Product</button>
        </form>
    </div>
@endsection

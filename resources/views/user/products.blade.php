@extends('layouts.app')

@section('content')
<div class="container">
    <h2>User Dashboard - Products</h2>

    <!-- Display Products -->
    <div class="row">
        @foreach ($products as $product)
            <div class="col-md-4">
                <div class="card">
                    <img src="{{ asset('storage/'.$product->image) }}" class="card-img-top" alt="Product Image">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">{{ $product->description }}</p>
                        <p class="card-text"><strong>Available: </strong>{{ $product->quantity }}</p>
                        <form action="{{ route('reserve', $product->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="file" name="order_image" class="form-control my-2" required>
                            <button type="submit" class="btn btn-primary">Reserve</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

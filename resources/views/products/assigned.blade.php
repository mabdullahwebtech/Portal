@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Assigned Products</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Image</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->description }}</td>
                        <td>{{ $product->quantity }}</td>
                        <td><img src="{{ asset($product->image) }}" width="50"></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

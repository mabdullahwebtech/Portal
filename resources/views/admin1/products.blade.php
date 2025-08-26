@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Admin Dashboard - Manage Products</h2>

    <!-- Add Product Form -->
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="text" name="name" class="form-control my-2" placeholder="Product Name" required>
        <textarea name="description" class="form-control my-2" placeholder="Description" required></textarea>
        <input type="number" name="quantity" class="form-control my-2" placeholder="Quantity" required>
        <input type="file" name="image" class="form-control my-2" required>
        <button type="submit" class="btn btn-success">Add Product</button>
    </form>

    <h3 class="mt-4">User Orders</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Product</th>
                <th>User</th>
                <th>Order Image</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>{{ $order->product->name }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td><img src="{{ asset('storage/'.$order->order_image) }}" width="100"></td>
                    <td>
                        <form action="{{ route('order.update', $order->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <select name="status" class="form-control">
                                <option value="Ordered" {{ $order->status == 'Ordered' ? 'selected' : '' }}>Ordered</option>
                                <option value="Reviewed" {{ $order->status == 'Reviewed' ? 'selected' : '' }}>Reviewed</option>
                                <option value="Delivered" {{ $order->status == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="Refunded" {{ $order->status == 'Refunded' ? 'selected' : '' }}>Refunded</option>
                            </select>
                            <button type="submit" class="btn btn-primary mt-2">Update</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

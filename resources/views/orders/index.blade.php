@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Orders</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Order Number</th>
                <th>Product</th>
                <th>PM</th>
                <th>Email</th>
                <th>Order Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->product->name }}</td>
                    <td>{{ $order->pm->name }}</td>
                    <td>{{ $order->email }}</td>
                    <td>
                        @if($order->order_image)
                            <img src="{{ asset('storage/' . $order->order_image) }}" width="50">
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('edit.order', $order->id) }}" class="btn btn-warning">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

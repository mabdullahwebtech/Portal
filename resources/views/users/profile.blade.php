@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-lg p-4 rounded-lg">
        <div class="text-center mb-4">
             <!--@if($user->profile_pic)-->
               <img src="{{ $user->profile_pic ? asset('storage/'.$user->profile_pic) : asset('storage/img/profile.jpg') }}" class="img-fluid rounded-circle border shadow" width="150" height="150">
            <!--@else-->
                <!--<img src="{{ asset('default-avatar.png') }}" class="img-fluid rounded-circle border shadow" width="150">-->
            <!--@endif-->
            <h2 class="mt-3 fw-bold">{{ $user->name }}</h2>
            <p class="text-muted">Member since {{ $user->created_at->format('F Y') }}</p>
        </div>

        <!-- User Info -->
        <div class="row">
            <div class="col-md-6">
                <h4 class="fw-bold">User Details</h4>
                {{-- <div class="col-md-6 text-center">
                    <a href="{{ route('chat.show', $user->id) }}" class="btn btn-primary btn-sm">Chat</a>
                </div> --}}
                <ul class="list-group mb-3">
                    <li class="list-group-item"><strong>Email:</strong> {{ $user->email }}</li>
                    <li class="list-group-item"><strong>Contact:</strong> {{ $user->contact ?? 'Not Available' }}</li>
                </ul>
            </div>


            <div class="col-md-6 text-center">
                <a href="{{ route('chat.show', $user->id) }}" class="btn btn-primary"><i class="fas fa-envelop"></i>Chat Box</a>
            </div>
        </div>

        <!-- Order History -->
        <div class= "table-responsive">


        <div class="mt-4">
            <h4 class="fw-bold">Order History</h4>
            @if($user->orders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mt-2">
                        <thead class="table-dark">
                            <tr>
                                <th>Image</th>
                                <th>Keyword</th>

                                <th>Status</th>
                                <th>Action</th>
                                <th>Order Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->orders as $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('pmm.products.view', $order->product->id) }}" class="d-flex align-items-center text-decoration-none">
                                            <img src="{{ asset('storage/' . $order->product->image) }}" width="50" class="rounded me-2">
                                            {{-- <span class="fw-semibold">{{ $order->product->name }}</span> --}}
                                        </a>
                                    </td>
<td>{{$order->product->keyword}}</td>
                                    <td>
                                        <span class="badge bg-{{ $order->status == 'Delivered' ? 'success' : 'warning' }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-info btn-sm">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    </td>
                                    <td>{{ $order->created_at->format('d M, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">No orders found.</p>
            @endif
        </div>
    </div>
    </div>
</div>
@endsection


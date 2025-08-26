@extends('layouts.app')

@section('content')
    <h2>Assigned Products</h2>
    <ul>
        @foreach($assignedProducts as $product)
            <li>{{ $product->name }}</li>
        @endforeach
    </ul>
@endsection

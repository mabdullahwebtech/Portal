@extends('layouts.app')

@section('content')
    <h2>Assigned Products</h2>
    <ul>
        @foreach($products as $product)
            <li>
                {{ $product->name }} - Assigned PMs:
                <ul>
                    @foreach($product->pms as $pm)
                        <li>{{ $pm->username }}</li>
                    @endforeach
                </ul>
            </li>
        @endforeach
    </ul>
@endsection

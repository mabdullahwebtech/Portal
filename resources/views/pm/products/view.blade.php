@extends('layouts.dashboard')

@section('content')
<div class="container mt-3">
    <div class="card shadow-lg p-4 border-0 rounded-3">
        <div class="row g-4">
            <div class="col-md-5 text-center">
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded shadow-sm">
            </div>
            <div class="col-md-7">
                <h2 class="text-primary fw-bold">{{ $product->name }}</h2>
                <p class="text-muted">{{ $product->description }}</p>
                <div class="mb-3">
                    <span class="badge bg-success">Market: {{ $product->market }}</span>
                    <span class="badge bg-warning">Limit: {{ $product->quantity }}</span>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Keyword:</label>
                    <input type="text" class="form-control" value="{{ $product->keyword }}" readonly>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Sold By:</label>
                    <input type="text" class="form-control" value="{{ $product->sold_by }}" readonly>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Product Link:</label>
                    <input type="text" class="form-control" value="{{ $product->link }}" readonly>
                </div>
                <button class="btn btn-secondary w-100" onclick="copyProductDetails()">Copy Details</button>
                <div class="mt-3">
                    @if ($product->quantity > 0)
                        <a href="{{ $product->link }}" class="btn btn-primary w-100 my-2" target="_blank">Place Order</a>
                        <a href="{{ route('order.create', $product->id) }}" class="btn btn-success w-100">Submit Order</a>
                    @else
                        <p class="text-danger text-center fw-bold">Out of Stock</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="mt-4 p-3 bg-light rounded shadow-sm">
            <h5 class="fw-bold">Instructions:</h5>
            <ul>
                <li>Review needs to be submitted after 7 days of shipment received.</li>
                <li>Must use keyword for product search.</li>
                <li>Buyer should be honest; scammer buyers will be restricted permanently.</li>
                <li>Don't search with Brand Name.</li>
            </ul>
            <h5 class="fw-bold">Refund Condition:</h5>
            <ul>
                <li>Refund will be processed after a 5-star review is live on Amazon.</li>
                <li>Refund time could be 48 to 72 hours.</li>
            </ul>
        </div>
    </div>
</div>

<script>
    function copyProductDetails() {
        const productDetails = `
            Keyword: {{ $product->keyword }}\n
            Sold By: {{ $product->sold_by }}\n
            Link: {{ $product->link }}
        `;
        navigator.clipboard.writeText(productDetails).then(() => {
            // alert('Product details copied!');
        }).catch(err => {
            console.error('Failed to copy: ', err);
        });
    }
</script>
@endsection
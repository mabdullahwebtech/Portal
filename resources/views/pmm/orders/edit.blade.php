@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-4">Edit Order</h2>

    <form action="{{ route('orders.update', $order->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <input type="number" class="form-control" id="product_id" name="product_id" value="{{ old('product_id', $order->product_id) }}" hidden>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status:</label>
            <select class="form-select" id="status" name="status">
                <option value="Refunded" {{ old('status', $order->status) == 'refunded' ? 'selected' : '' }}>Refunded</option>
                <option value="onhold" {{ old('status', $order->status) == 'onhold' ? 'selected' : '' }}>On Hold</option>
                <option value="ordered" {{ old('status', $order->status) == 'ordered' ? 'selected' : '' }}>Ordered</option>
                <option value="Delivered" {{ old('status', $order->status) == 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="canceled" {{ old('status', $order->status) == 'canceled' ? 'selected' : '' }}>Cancelled</option>
                <option value="Reviewed" {{ old('status', $order->status) == 'Reviewed' ? 'selected' : '' }}>Reviewed</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="remarks" class="form-label">Remarks:</label>
            <textarea class="form-control" id="remarks" name="remarks" rows="3">{{ old('remarks', $order->remarks) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Refund Image:</label>
            <div class="img-preview mb-2" id="imagePreview">
                @if($order->refund_image)
                    <img src="{{ asset('storage/' . $order->refund_image) }}" alt="Refund Image">
                @else
                    <span>No Image</span>
                @endif
            </div>
            <input type="file" class="form-control" id="refund_image" name="refund_image" accept="image/*" onchange="previewImage(event)">
        </div>

        <button type="submit" class="btn btn-primary w-100">Update Order</button>
    </form>
</div>

<script>
    function previewImage(event) {
        const imagePreview = document.getElementById('imagePreview');
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.innerHTML = `<img src="${e.target.result}" alt="Preview Image">`;
            }
            reader.readAsDataURL(file);
        } else {
            imagePreview.innerHTML = '<span>No Image</span>';
        }
    }
</script>

<style>
    body {
        background-color: #f8f9fa;
    }
    .container {
        max-width: 800px; /* Responsive width */
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
        margin: 0 auto; /* Center the container */
    }
    .img-preview {
        width: 100%;
        max-width: 100px;
        height: 100px;
        background-color: #e9ecef;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 5px;
        overflow: hidden;
    }
    .img-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    /* Ensure form fields are responsive */
    @media (max-width: 576px) {
        .container {
            padding: 15px;
        }
        .img-preview {
            max-width: 80px;
            height: 80px;
        }
    }
</style>

@endsection

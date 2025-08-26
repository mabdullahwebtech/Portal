@extends('layouts.dashboard')

@section('content')
<!-- Main Content -->
<div class="container-fluid">
    <div class="card shadow-lg p-4 border-0 rounded-3">
        <h2 class="text-dark fw-semibold mb-4">Order Details</h2>

        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('order.edit', $order->id) }}" class="btn btn-primary btn-sm">
                <i class="fas fa-edit"></i> Edit Order
            </a>
        </div>

        <div class="row">
            <!-- Image Container -->
            <div class="col-12 col-md-6 mb-3">
                <div class="img-container" id="imageContainer">
                    <div class="img-preview-container">
                        <img id="orderImagePreview"
                             src="{{ $order->order_image ? asset('storage/' . $order->order_image) : 'https://via.placeholder.com/600x400?text=No+Image' }}"
                             alt="Product Image"
                             class="img-thumbnail"
                             onclick="enlargeImage('orderImagePreview')">
                    </div>
                    <div class="img-preview-container">
                        <img id="refundImagePreview"
                             src="{{ $order->refund_image ? asset('storage/' . $order->refund_image) : 'https://via.placeholder.com/600x400?text=No+Image' }}"
                             alt="Refund Image"
                             class="img-thumbnail"
                             onclick="enlargeImage('refundImagePreview')">
                    </div>
                    <div class="img-preview-container">
                        <img id="reviewImagePreview"
                             src="{{ $order->review_image ? asset('storage/' . $order->review_image) : 'https://via.placeholder.com/600x400?text=No+Image' }}"
                             alt="Review Image"
                             class="img-thumbnail"
                             onclick="enlargeImage('reviewImagePreview')">
                    </div>
                </div>
            </div>

            <!-- Order Details Container -->
            <div class="col-12 col-md-6 mb-3">
                <div class="details-container">
                    <form>
                        <div class="mb-3">
                            <label for="order_number" class="form-label">Order Number:</label>
                            <input type="text" id="order_number" value="{{ $order->order_number }}" class="form-control" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email:</label>
                            <input type="email" id="email" value="{{ $order->email }}" class="form-control" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="sold_by" class="form-label">Sold By:</label>
                            <input type="text" id="sold_by" value="{{ $order->product->sold_by }}" class="form-control" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="keywords" class="form-label">Keywords:</label>
                            <input type="text" id="keywords" value="{{ $order->product->keyword }}" class="form-control" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="order_status" class="form-label">Order Status:</label>
                            <input type="text" id="order_status" value="{{ $order->status }}" class="form-control" disabled>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .card {
        border-radius: 15px;
    }

    .img-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .img-preview-container {
        width: 100%;
        height: 200px;
        background-color: #f0f0f0;
        border: 1px solid #ddd;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
    }

    .img-thumbnail {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 10px;
        cursor: pointer;
        transition: transform 0.3s ease;
    }

    .img-thumbnail:hover {
        transform: scale(1.1);
    }

    .details-container {
        background-color: #f9f9f9;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .form-control {
        border-radius: 0.5rem;
        font-size: 1rem;
    }

    .form-label {
        font-weight: bold;
    }

    .badge {
        font-size: 14px;
        padding: 8px 12px;
        border-radius: 20px;
    }

    .bg-warning {
        background-color: #ffc107 !important;
    }

    /* Image preview modal */
    #imageModal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
        justify-content: center;
        align-items: center;
    }

    #imageModal img {
        width: 80%;
        max-width: 800px;
        border-radius: 10px;
    }

    #imageModal .close-btn {
        position: absolute;
        top: 20px;
        right: 20px;
        color: #fff;
        font-size: 30px;
        cursor: pointer;
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .img-preview-container {
            height: 150px;
        }

        .details-container {
            padding: 15px;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    function enlargeImage(imageId) {
        var imageUrl = document.getElementById(imageId).src;
        var modal = document.createElement('div');
        modal.id = 'imageModal';
        modal.innerHTML = `
            <div class="close-btn" onclick="closeModal()">×</div>
            <img src="${imageUrl}" alt="Enlarged Image">
        `;
        document.body.appendChild(modal);
        modal.style.display = 'flex';
    }

    function closeModal() {
        var modal = document.getElementById('imageModal');
        modal.style.display = 'none';
        document.body.removeChild(modal);
    }
</script>
@endsection

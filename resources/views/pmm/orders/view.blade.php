@extends('layouts.app')

@section('content')

<style>
    .custom-img {
        width: 100%;
        height: 500px; /* You can change the height as needed */
        object-fit: cover; /* Maintain aspect ratio without stretching */
        cursor: pointer;
        transition: transform 0.3s ease-in-out;
    }

    .custom-img:hover {
        transform: scale(1.05);
    }

    .modal-img {
        width: 100%;
        height: auto;
        object-fit: contain; /* Ensures the image is fully visible without cropping */
    }

    .form-field {
        margin-bottom: 1rem;
    }

    .form-label {
        font-weight: bold;
    }

    .form-text {
        color: #555;
    }

    .badge {
        font-size: 1rem;
    }

    .form-text-muted {
        color: #6c757d !important;
    }

    .input-group-text {
        font-size: 14px;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    /* Additional Styling for Modal */
    .modal-dialog {
        max-width: 80%;
    }

    .form-control {
        margin-bottom: 0.75rem;
    }

    .copy-icon {
        cursor: pointer;
        color: #007bff;
    }

    .copy-icon:hover {
        color: #0056b3;
    }
</style>

<div class="container-fluid">
    <div class="main-content">
        <div class="order-details">
            <!-- Order Header -->

            <div class="row">
                <!-- Images Container -->
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Images</h5>
                        </div>
                        <div class="card-body">
                            <!-- Product Image -->
                            <div class="form-field">
                                <label class="form-label">Order Image</label>
                                @if($order->order_image)
                                    <img src="{{ asset('storage/' . $order->order_image) }}" class="img-thumbnail custom-img" onclick="openModal(this.src)">
                                @else
                                    <span class="form-text text-muted">No Image Available</span>
                                @endif
                            </div>
                            
                              <div class="form-field">
                                <label class="form-label">Summary Image</label>
                                @if($order->summary_image)
                                    <img src="{{ asset('storage/' . $order->summary_image) }}" class="img-thumbnail custom-img" onclick="openModal(this.src)">
                                @else
                                    <span class="form-text text-muted">No Image Available</span>
                                @endif
                            </div>

                            <!-- Refund Image -->
                            <div class="form-field">
                                <label class="form-label">Refund Image</label>
                                @if($order->refund_image)
                                    <img src="{{ asset('storage/' . $order->refund_image) }}" class="img-thumbnail custom-img" onclick="openModal(this.src)">
                                @else
                                    <span class="form-text text-muted">No Refund Image</span>
                                @endif
                            </div>

                            <!-- Review Image -->
                            <div class="form-field">
                                <label class="form-label">Review Image</label>
                                @if($order->review_image)
                                    <img src="{{ asset('storage/' . $order->review_image) }}" class="img-thumbnail custom-img" onclick="openModal(this.src)">
                                @else
                                    <span class="form-text text-muted">No Review Image</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Text Information Container -->
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Order Details</h5>
                            <form action="{{ route('orders.edit', $order->id) }}" method="GET" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fas fas-pencil"></i> Edit
                                </button>
                            </form>
                        </div>
                        <div class="card-body">
                            
                            <!-- Order Number -->
                           <div class="form-group">
    <label class="form-label"><i class="bi bi-person"></i> Order Number</label>
    <div class="input-group">
        <input type="text" class="form-control" value="{{ $order->order_number }}" id="orderNumber" readonly>
        <span class="input-group-text copy-icon" onclick="copyToClipboard()">
            <i class="bi bi-clipboard">Copy</i>
        </span>
    </div>
</div>

                            <!-- Paypal -->
                         <div class="form-group">
    <label class="form-label"><i class="bi bi-clipboard-check"></i> Paypal</label>
    <div class="input-group">
        <input type="text" class="form-control" value="{{ $order->email }}" id="paypalEmail" readonly>
        <span class="input-group-text copy-icon" onclick="copyToClipboard()">
            <i class="bi bi-clipboard"></i>
        </span>
    </div>
</div>
                            <!-- Buyer -->
                            <div class="form-group">
                                <label class="form-label"><i class="bi bi-person"></i> Buyer</label>
                                <input type="text" class="form-control" value="{{ $order->pm->name }}" readonly>
                            </div>
                            
                              <div class="form-group">
                                <label class="form-label"><i class="bi bi-person"></i> Sold By</label>
                                <input type="text" class="form-control" value="{{ $order->product->sold_by }}" readonly>
                            </div>


                            <!-- Order Status -->
                            <div class="form-group">
                                <label class="form-label"><i class="bi bi-clipboard-check"></i> Status</label>
                                <input type="text" class="form-control" value="{{ $order->status }}" readonly>
                            </div>

                            <!-- Order Date -->
                            <div class="form-group">
                                <label class="form-label"><i class="bi bi-calendar"></i> Order Date</label>
                                <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($order->created_at)->format('d M, Y') }}" readonly>
                            </div>

                            <!-- Review and Refund Dates -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label"><i class="bi bi-calendar-check"></i> Review Date</label>
                                        <input type="text" class="form-control" value="{{ $order->review_date ? \Carbon\Carbon::parse($order->review_date)->format('d M, Y') : 'No Review' }}" readonly>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label"><i class="bi bi-calendar-x"></i> Refund Date</label>
                                        <input type="text" class="form-control" value="{{ $order->refund_date ? \Carbon\Carbon::parse($order->refund_date)->format('d M, Y') : 'No Refund' }}" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Enlarged Image -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-body">
                <img src="" alt="Enlarged Image" class="modal-img" id="modalImg">
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Open the modal with the clicked image source
    function openModal(imageSrc) {
        const modal = new bootstrap.Modal(document.getElementById('imageModal'));
        const modalImg = document.getElementById('modalImg');
        modalImg.src = imageSrc;
        modal.show();
    }

    // Function to copy both the order number and paypal email to clipboard
    function copyToClipboard() {
        var orderNumberText = document.getElementById('orderNumber');
        var paypalEmailText = document.getElementById('paypalEmail');
        
        // Create a temporary input field to copy both values
        var tempInput = document.createElement('input');
        document.body.appendChild(tempInput);
        
        // Combine both values with a separator, like a space or comma
        tempInput.value = orderNumberText.value + ' ' + paypalEmailText.value;
        
        // Select and copy the combined text
        tempInput.select();
        tempInput.setSelectionRange(0, 99999); // For mobile devices
        document.execCommand("copy");
        
        // Remove the temporary input field
        document.body.removeChild(tempInput);
    }
</script>


@endsection

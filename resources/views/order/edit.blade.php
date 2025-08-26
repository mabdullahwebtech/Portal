@extends('layouts.dashboard')

@section('content')
<div class="container py-5">
    <form action="{{ route('order.update', $order->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <!-- Image Section -->
            <div class="col-12 col-md-6">
                <div class="card shadow-lg p-4 rounded-4 border-0">
                    <!--<h5 class="text-center fw-bold mb-3">Order Images</h5>-->

                    <div class="text-center mb-4">
                        <!--<label class="form-label fw-bold">Order Image</label>-->
                        <div class="upload-container">
                            <img id="orderImagePreview" class="img-fluid rounded shadow-sm" width="120" 
                                src="{{ $order->order_image ? asset('storage/' . $order->order_image) : 'https://via.placeholder.com/120' }}" 
                                alt="Order Image" onclick="showImageModal('orderImagePreview')">
                            <input type="file" name="order_image" id="order_image" class="d-none" accept="image/*" 
                                onchange="previewImage(this, 'orderImagePreview')">
                            <button type="button" class="btn btn-outline-primary mt-2" onclick="document.getElementById('order_image').click()">Change Image</button>
                        </div>
                    </div>

                    <div class="text-center">
                         <label for="status" class="form-label fw-bold" style="background-color: #ffcccc; color: #8b0000; padding: 5px; border-radius: 5px;">
  Upload Review Image and Change Status to Get Refund
</label>

                        <!--<label class="form-label fw-bold">Upload Review Image and Change Status to Get Refund</label>-->
                        <div class="upload-container">
                            <img id="reviewImagePreview" class="img-fluid rounded shadow-sm" width="120" 
                                src="{{ $order->review_image ? asset('storage/' . $order->review_image) : 'https://via.placeholder.com/120' }}" 
                                alt="Review Image" onclick="showImageModal('reviewImagePreview')">
                            <input type="file" name="review_image" id="review_image" class="d-none" accept="image/*" 
                                onchange="previewImage(this, 'reviewImagePreview')">
                            <button type="button" class="btn btn-outline-primary mt-2" onclick="document.getElementById('review_image').click()">Change Image</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Section -->
            <div class="col-12 col-md-6">
                <div class="card shadow-lg p-4 rounded-4 border-0">
                    <h5 class="text-center fw-bold mb-3">Order Details</h5>

                    <div class="mb-3">
                        <label for="order_number" class="form-label fw-bold">Order Number</label>
                        <input type="text" name="order_number" id="order_number" class="form-control shadow-sm" value="{{ $order->order_number }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Email</label>
                        <input type="email" name="email" id="email" class="form-control shadow-sm" value="{{ $order->email }}" required>
                    </div>

                    <div class="mb-3">
 <label for="status" class="form-label fw-bold" style="background-color: #ffcccc; color: #8b0000; padding: 5px; border-radius: 5px;">
    Change Status if You Have Uploaded Review Image
</label>


                        <select name="status" id="status" class="form-select shadow-sm" required>
                            <option value="Ordered" {{ $order->status == 'Ordered' ? 'selected' : '' }}>Ordered</option>
                            <option value="Reviewed" {{ $order->status == 'Reviewed' ? 'selected' : '' }}>Reviewed</option>
                            <option value="canceled" {{ $order->status == 'canceled' ? 'selected' : '' }}>Canceled</option>
                            <option value="onhold" {{ $order->status == 'onhold' ? 'selected' : '' }}>On Hold</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="remarks" class="form-label fw-bold">Remarks (Optional)</label>
                        <textarea name="remarks" id="remarks" class="form-control shadow-sm" rows="3">{{ old('remarks', $order->remarks) }}</textarea>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-4 shadow">
                            <i class="fas fa-save"></i> Update Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header">
                <h5 class="modal-title">Image Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="" id="modalImage" class="img-fluid rounded shadow-lg" alt="Large Image">
            </div>
        </div>
    </div>
</div>
@endsection


<style>
    body { background-color: #f4f5f7; }
    .container { max-width: 850px; }
    .card { border-radius: 12px; border: none; }
    .form-control, .form-select { border-radius: 8px; border: 1px solid #ddd; padding: 10px; }
    .btn-primary { background: linear-gradient(135deg, #007bff, #0056b3); border: none; transition: 0.3s; }
    .btn-primary:hover { background: linear-gradient(135deg, #0056b3, #004494); }
    .upload-container { position: relative; display: inline-block; }
    .upload-container img { cursor: pointer; transition: transform 0.3s; }
    .upload-container img:hover { transform: scale(1.05); }
</style>



<script>
    function showImageModal(imageId) {
        var imgSrc = document.getElementById(imageId).src;
        document.getElementById('modalImage').src = imgSrc;
        var modal = new bootstrap.Modal(document.getElementById('imageModal'));
        modal.show();
    }

    function previewImage(input, previewId) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById(previewId).src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

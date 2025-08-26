@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
    <div class="container py-4">
        <div class="card shadow-lg p-3 border-0 rounded-3">
            <form action="{{ route('pmm.products') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="text-primary fw-bold">Add Product</h3>
                </div>

                <!-- Display Success Message -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Display Error Messages -->
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Product Name -->
                <!--<div class="form-group mb-3">-->
                <!--    <label for="name" class="fw-semibold">Product Name</label>-->
                <!--    <input type="text" name="name" id="name" placeholder="Product Name" required class="form-control form-control-lg">-->
                <!--</div>-->

                <!-- Keyword -->
                <div class="form-group mb-3">
                    <label for="keyword" class="fw-semibold">Keyword</label>
                    <input type="text" name="keyword" id="keyword" placeholder="Product Keyword" required class="form-control form-control-lg">
                </div>

                <!-- Link or ASIN -->
                <div class="form-group mb-3">
                    <label for="link" class="fw-semibold">Link or ASIN</label>
                    <input type="text" name="link" id="link" placeholder="Product Link" required class="form-control form-control-lg">
                </div>

                <!-- Sold By -->
                <div class="form-group mb-3">
                    <label for="sold_by" class="fw-semibold">Sold By</label>
                    <input type="text" name="sold_by" id="sold_by" placeholder="Sold By (e.g., Vendor Name)" required class="form-control form-control-lg">
                </div>

              

                <!-- Product Description -->
                <div class="form-group mb-3">
                    <label for="description" class="fw-semibold">Product Description</label>
                    <textarea name="description" id="description" placeholder="Product Description" required class="form-control form-control-lg" rows="4"></textarea>
                </div>

                <!-- Image -->
                <div class="form-group mb-3">
                    <label for="image" class="fw-semibold">Product Image</label>
                    <input type="file" name="image" id="image" accept="image/*" required class="form-control form-control-lg" onchange="previewImage(event)">
                    <img id="image-preview" class="image-preview mt-2" src="" alt="Image Preview" style="display: none;">
                </div>

                <!-- Quantity -->
                <!--<div class="form-group mb-3">-->
                <!--    <label for="quantity" class="fw-semibold">Quantity</label>-->
                <!--    <input type="number" name="quantity" id="quantity" placeholder="Quantity" required class="form-control form-control-lg" min="1">-->
                <!--</div>-->

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary btn-lg w-100">Add Product</button>
            </form>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        body {
            background-color: #f8f9fa;
        }

        .container {
            max-width: 700px;
        }

        .card {
            background-color: #ffffff;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .form-group label {
            font-weight: 600;
            color: #495057;
            font-size: 16px;
        }

        .form-control-lg {
            font-size: 16px;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ced4da;
            background-color: #f8f9fa;
        }

        .form-control-lg:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
            background-color: #ffffff;
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
            font-size: 16px;
            font-weight: 600;
            padding: 12px;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .image-preview {
            max-width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 10px;
        }

        .alert {
            border-radius: 8px;
            font-size: 14px;
            padding: 12px;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }

        /* Responsive Design for Mobile */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            .card {
                padding: 15px;
            }

            .form-control-lg {
                font-size: 14px;
                padding: 10px;
            }

            .btn-primary {
                font-size: 14px;
                padding: 10px;
            }

            .form-group label {
                font-size: 14px;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            const reader = new FileReader();

            reader.onload = function(e) {
                const preview = document.getElementById('image-preview');
                preview.src = e.target.result;
                preview.style.display = 'block';
            }

            if (file) {
                reader.readAsDataURL(file);
            }
        }
    </script>
@endpush
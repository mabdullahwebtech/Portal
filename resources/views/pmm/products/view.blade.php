@extends('layouts.app')

@section('content')
<div class="container">
    <div class="product-detail">
        <!-- Product Information -->
        <div class="product-info">
            <div class="product-image-container">
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-image">
            </div>
            <div class="product-details">
                <!-- Always Visible Edit Button -->
                <button class="copy-btn" onclick="copyProductDetails()">
                    <i class="fas fa-copy" style="font-size: 11px;"></i> Copy Details
                </button>

                <!-- Product Details Form Fields -->
                <div class="form-field">
                    <label for="keyword">Keyword:</label>
                    <input type="text" id="keyword" value="{{ $product->keyword }}" readonly class="form-control">
                </div>
                
                <div class="form-field">
                    <label for="link">Link:</label>
                    <input type="text" id="link" value="{{ $product->link }}" readonly class="form-control">
                </div>

                <div class="form-field">
                    <label for="sold_by">Sold By:</label>
                    <input type="text" id="sold_by" value="{{ $product->sold_by }}" readonly class="form-control">
                </div>

                <div class="form-field">
                    <label for="market">Market:</label>
                    <input type="text" id="market" value="{{ $product->market }}" readonly class="form-control">
                </div>

                <div class="form-field">
                    <label for="description">Note:</label>
                    <input type="text" id="description" value="{{ $product->description }}" readonly class="form-control">
                </div>

                <!-- Edit Button -->
                <a href="{{ route('products.edit', $product->id) }}" class="btn order-btn btn-sm">Edit</a>
            </div>
        </div>

        <!-- Additional Information Sections -->
        <div class="additional-info">
            <h5>Product Type:</h5>
            <p>Text Review</p>

            <h5>Instructions:</h5>
            <p>1. Review needs to be submitted after 7 days of shipment received. 2. Must use keyword for product search. 3. Don't search with Brand Name.</p>

            <h5>Refund Condition:</h5>
            <p>1. Refund will be processed on a 5-star review live on Amazon. 2. Product cost + pp fee (Refund time could be 96 to 120 hours).</p>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<!-- Copy Product Details Function -->
<script>
    function copyProductDetails() {
        const productDetails = `

            Keyword: {{ $product->keyword }}\n
            Sold By: {{ $product->sold_by }}\n
            Description: {{ $product->description }}
        `;

        navigator.clipboard.writeText(productDetails).then(() => {
            // alert('Product details copied to clipboard!');
        }).catch(err => {
            console.error('Failed to copy: ', err);
        });
    }
</script>

<style>
    /* General Styles */
    body {
        background-color: #f8f9fa;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }

    /* Navbar */
    .navbar {
        background-color: #ffffff;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .navbar-brand {
        font-weight: bold;
        color: #333 !important;
    }

    .nav-link {
        color: #333 !important;
    }

    .nav-link:hover {
        color: #007bff !important;
    }

    /* Product Detail Page Styling */
    .product-detail {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 15px;
    }

    .product-info {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: flex-start;
        margin-bottom: 20px;
        width: 100%;
        max-width: 900px;
        background-color: #fff;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .product-image-container {
        flex: 1;
        max-width: 300px;
        margin-right: 0px;
        text-align: left;
        margin-left: 12%;
    }

    .product-image {
        width: 50%;
        height: auto;
        margin-left: -50px;
        justify-items: left;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .product-details {
        flex: 2;
        max-width: 500px;
        text-align: left;
    }

    .form-field {
        margin-bottom: 15px;
    }

    .form-field label {
        font-size: 14px;
        color: #333;
        margin-bottom: 5px;
    }

    .form-field input {
        width: 100%;
        padding: 12px;
        font-size: 16px;
        border: 1px solid #ddd;
        border-radius: 6px;
        background-color: #f8f9fa;
        color: #333;
    }

    .copy-btn {
        background-color: #6c757d;
        color: white;
        border: none;
        padding: 6px 10px;
        border-radius: 5px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
    }

    .copy-btn:hover {
        background-color: #5a6268;
    }

    .order-btn {
        background-color: #007bff;
    }

    .order-btn:hover {
        background-color: #0056b3;
    }

    .out-of-stock {
        font-size: 16px;
        color: red;
        font-weight: bold;
        margin-top: 20px;
    }

    .additional-info {
        margin-top: 20px;
        background-color: #fff;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 900px;
    }

    .additional-info h5 {
        font-size: 18px;
        color: #333;
        margin-bottom: 12px;
    }

    .additional-info p {
        font-size: 14px;
        color: #555;
        line-height: 1.6;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .product-info {
            flex-direction: column;
            text-align: center;
        }

        .product-image-container {
            margin-right: 0;
            margin-bottom: 20px;
            width: 90%;
            height: 50%;
        }

        .product-description {
            font-size: 12px;
        }

        .product-quantity {
            font-size: 14px;
        }

        .copy-btn {
            font-size: 10px;
            padding: 4px 8px;
        }
    }
</style>

@endsection

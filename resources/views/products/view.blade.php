<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Product Detail</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <button class="btn btn-outline-dark d-lg-none mobile-menu-btn" id="sidebarToggle">
                <i class="fas fa-bars"></i> Menu
            </button>
            <a class="navbar-brand mx-3" href="#">Dashboard</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">{{ Auth::user()->name }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('logout') }}">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div id="sidebar">
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="#">{{ Auth::user()->name }}</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('pm.products') }}">Products</a></li>
            <li class="nav-item">
                <a class="nav-link" href="#ordersSubMenu" data-bs-toggle="collapse">Orders</a>
                <ul class="collapse" id="ordersSubMenu">
                    <li><a class="nav-link ms-3" href="{{ route('pm.orders', ['status' => 'ordered']) }}">All</a></li>
                    <li><a class="nav-link ms-3" href="{{ route('pm.ordered') }}">Ordered</a></li>
                    <li><a class="nav-link ms-3" href="{{ route('pm.reviewed') }}">Reviewed</a></li>
                    <li><a class="nav-link ms-3" href="{{ route('pm.delivered') }}">Delivered</a></li>
                    <li><a class="nav-link ms-3" href="{{ route('pm.refunded') }}">Refunded</a></li>
                </ul>
            </li>
            <li class="nav-item"><a class="nav-link" href="#">About</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('logout') }}">Logout</a></li>
        </ul>
    </div>

    <!-- Overlay for Sidebar -->
    <div id="overlay" class="overlay"></div>

    <!-- Content Area -->
    <div class="content-area">
        <div class="container">
            <div class="product-detail">
                <!-- Product Information -->
                <div class="product-info">
                    <div class="product-image-container">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-image">
                    </div>
                    <div class="product-details">
                        {{-- <h2>{{ $product->name }}</h2> --}}
                        <button class="copy-btn" onclick="copyProductDetails()">
                            <i class="fas fa-copy"></i> Copy Details
                        </button>
                        <p class="product-description">Keyword: {{ $product->keyword }}</p>
                        <p class="product-description">Sold By: {{ $product->sold_by }}</p>
                        <p class="product-quantity">Limit: {{ $product->quantity }}</p>
                        <p class="product-description">Description: {{ $product->description }}</p>

                        <!-- Single Copy Button -->


                        @if ($product->quantity > 0)
                            <a href="{{ route('order.create', $product->id) }}" class="btn order-btn">Create Order</a>
                        @else
                            <p class="out-of-stock">Out of Stock</p>
                        @endif
                    </div>
                </div>

                <!-- Additional Information Sections -->
                <div class="additional-info">
                    <h5>Product Type:</h5>
                    <p>Text Review</p>

                    <h5>Instructions:</h5>
                    <p>1. Review need to be submitted after 7 days of shipment received. 2. Must use keyword for product search. 3. Buyer should be honest, scammer buyer is responsibility of agent. 4. Don't search with Brand Name. 5. A pm should provide buyer’s verification in case a pmm asks for it in case of expensive products.</p>

                    <h5>Refund Condition:</h5>
                    <p>1. Refund will be processed on 5-star review live on Amazon. 2. Product cost + pp fee (Refund time could be 96 to 120 hours).</p>

                    <h5>Commission Condition:</h5>
                    <p>1. Full Commission will be paid on mature leads. 2. Mature lead will be considered those orders which are refunded against 5-star reviews. 3. Not included deleted and feedback. 4. On deleted, commission will be paid as per Adverzpro rule.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Sidebar Toggle Script -->
    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('sidebar-open');
            document.getElementById('overlay').classList.toggle('active');
        });

        document.getElementById('overlay').addEventListener('click', function () {
            document.getElementById('sidebar').classList.remove('sidebar-open');
            this.classList.remove('active');
        });

        // Copy Product Details Function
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

        /* Sidebar */
        #sidebar {
            position: fixed;
            top: 0;
            left: -250px; /* Hidden by default on mobile */
            height: 100%;
            width: 250px;
            background-color: #fff;
            padding-top: 20px;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            transition: 0.3s ease-in-out;
            z-index: 1050; /* Ensure it overlays content */
        }

        #sidebar .nav-link {
            color: #333;
            font-weight: bold;
            padding: 12px 20px;
            display: block;
        }

        #sidebar .nav-link:hover {
            background-color: #007bff;
            color: white;
        }

        /* Ensure sidebar is open on larger screens */
        @media (min-width: 769px) {
            #sidebar {
                left: 0 !important;
            }
            .content-area {
                margin-left: 250px;
            }
        }

        /* Sidebar Open for Mobile */
        .sidebar-open {
            left: 0 !important;
        }

        /* Content Area */
        .content-area {
            padding: 30px;
            transition: margin-left 0.3s ease-in-out;
        }

        /* Mobile Menu Button */
        .mobile-menu-btn {
            font-size: 18px;
            padding: 10px 20px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Overlay when sidebar is open */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            z-index: 1049;
        }

        .overlay.active {
            display: block;
        }

        /* Product Detail Page Styling */
        .product-detail {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px;
        }

        .product-info {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: flex-start;
            margin-bottom: 30px;
            width: 100%;
            max-width: 1200px;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .product-image-container {
            flex: 1;
            max-width: 500px;
            margin-right: 30px;
            text-align: center;
        }

        .product-image {
            width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .product-details {
            flex: 2;
            max-width: 600px;
        }

        .product-details h2 {
            font-size: 32px;
            color: #333;
            margin-bottom: 20px;
        }

        .product-description {
            font-size: 16px;
            color: #555;
            margin-top: 10px;
            line-height: 1.6;
        }

        .product-price,
        .product-quantity {
            font-size: 18px;
            color: #333;
            margin-top: 10px;
        }

        .product-actions {
            text-align: center;
            margin-top: 30px;
        }

        .product-actions .btn {
            padding: 12px 30px;
            font-size: 16px;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            margin: 10px;
        }

        .reserve-btn {
            background-color: #28a745;
        }

        .reserve-btn:hover {
            background-color: #218838;
        }

        .order-btn {
            background-color: #007bff;
        }

        .order-btn:hover {
            background-color: #0056b3;
        }

        .out-of-stock {
            font-size: 18px;
            color: red;
            font-weight: bold;
            margin-top: 20px;
        }

        /* Copy Button Styling */
        .copy-btn {
            background-color: #6c757d;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
        }

        .copy-btn:hover {
            background-color: #5a6268;
        }

        /* Additional Info Sections */
        .additional-info {
            margin-top: 30px;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 1200px;
        }

        .additional-info h5 {
            font-size: 20px;
            color: #333;
            margin-bottom: 15px;
        }

        .additional-info p {
            font-size: 16px;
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
            }

            .product-details h2 {
                font-size: 24px;
            }

            .product-description {
                font-size: 14px;
            }

            .product-price,
            .product-quantity {
                font-size: 16px;
            }

            .product-actions .btn {
                width: 100%;
                margin: 5px 0;
            }
        }
    </style>
</body>
</html>

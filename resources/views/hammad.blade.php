<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Giveaway Produts</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        body {
           /*backdrop-filter: blur(10px);*/
   background: linear-gradient(135deg, #fff8e1, #ffecb3, #ffe082);
            font-family: 'Segoe UI', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        .app-header {
            position: sticky;
            top: 0;
            z-index: 999;
            background-color: #fff;
            padding: 10px 16px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .app-header input {
            border-radius: 8px;
            padding: 6px 12px;
            border: 1px solid #ddd;
            font-size: 14px;
               z-index: 999;
            width: 100%;
            margin-left: 10px;
        }

        .menu-panel {
            display: none;
            background: #111827;
            color: white;
               z-index: 999;
            padding: 15px;
        }

        .menu-panel.active {
            display: block;
               z-index: 999;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            0% { opacity: 0; transform: translateY(-10px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .product-list {
            padding: 1px;
        }

        .product-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 14px;
            display: flex;
            margin-bottom: 18px;
            align-items: flex-start;
            min-height: 130px;
        }

        .product-card img {
            width: 110px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            margin-right: 12px;
            cursor: pointer;
        }

        .product-info {
            flex: 1;
        }

        .product-info h6 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .product-info p {
            font-size: 13px;
            margin-bottom: 3px;
            color: #555;
        }

        .product-buttons {
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }

        .product-buttons a {
            flex: 1;
            font-size: 13px;
        }

        #imageModal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            height: 100%;
            z-index: 9999;
            background: rgba(0, 0, 0, 0.8);
            justify-content: center;
            align-items: center;
        }
        
        /* Instagram Button Styling */
.btn-instagram {
    display: block;
    width: 100%;
    background: #E1306C; /* Instagram Pink */
    color: #fff;
    font-weight: bold;
    text-align: center;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
    font-size: 16px;
}

.btn-instagram i {
    margin-right: 8px;
    font-size: 18px;
    margin-bottom: 8px;
}

.btn-instagram:hover {
    background: #C13584; /* Darker shade for hover */
    text-decoration: none;
    transform: scale(1.05);
}

        
        

        #imageModal img {
            width: 400px;
            height: 700px;
            object-fit: cover;
            border-radius: 12px;
        }

        #imageModal .close {
            position: absolute;
            top: -20px;
            right: 20px;
            font-size: 68px;
            color: blue;
            cursor: pointer;
        }

        .nav-link {
            text-decoration: none;
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="app-header">
    <button onclick="toggleMenu()" class="btn btn-sm btn-outline-dark">
        <i class="fas fa-bars"></i>
    </button>
    <input type="text" id="keywordFilter" onkeyup="filterProducts()" placeholder="Search...">
</div>
<div>
   <li>
    <a href="https://www.instagram.com/dailygiveaway_01?utm_source=qr&igsh=ZWpxMnN6c2Rma3l0" target="_blank" class="btn-instagram">
        <i class="fab fa-instagram"></i> Contact on Instagram
    </a>
</li>

</div>
<!-- Menu Panel -->
<div class="menu-panel" id="menuPanel">
    <ul class="list-unstyled mb-0">
        <li><a href="#all-products" class="text-white d-block py-2 nav-link">All Products</a></li>
        <li><a href="#about" class="text-white d-block py-2 nav-link">About</a></li>
        <!--<li><a href="{{ url('stopproducts') }}" class="text-danger d-block py-2 nav-link">Stop Products</a></li>-->
    </ul>
</div>

<!-- Product List -->
<div class="product-list" id="all-products">
    @foreach ($products as $product)
        <div class="product-card animate__animated animate__fadeInUp" data-keyword="{{ strtolower($product->keyword) }}">
            <img src="{{ asset('storage/' . $product->image) }}?width=300" onclick="openModal(this)" alt="Product">

            <div class="product-info">
                <h6>{{ $product->keyword }}</h6>
              <p><strong>Sold by:</strong> {{ \Illuminate\Support\Str::limit($product->sold_by, 15, '...') }}</p>

                <p><strong>Type:</strong> {{ $product->description }}</p>
                <div class="product-buttons">
                    <a href="{{ route('seeproduct.view', $product->id) }}" class="btn btn-outline-primary btn-sm">View</a>
                    <a href="{{ $product->link }}" class="btn btn-warning btn-sm">Order</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- About Section -->
<div class="product-list" id="about">
    <div class="bg-white rounded-3 shadow-sm p-3">
        <h5>About</h5>
        <p>Place Order Carefully And always make sure Sold by is correct and Share with us Screenshot as soon as possible and for further information and details Contact with Us</p>
    </div>
</div>

<!-- Stop Products Section -->
<!--<div class="product-list" id="stop-products">-->
<!--    <div class="bg-white rounded-3 shadow-sm p-3">-->
<!--        <h5>Stop Products</h5>-->
<!--        <p>No products are stopped currently. You can enable or disable them in your admin panel.</p>-->
<!--    </div>-->
<!--</div>-->

<!-- Image Modal -->
<div id="imageModal" onclick="closeModal()">
    <span class="close">&times;</span>
    <img id="modalImage" src="" alt="Zoomed Image">
</div>

<!-- JS -->
<script>
    function toggleMenu() {
        const panel = document.getElementById('menuPanel');
        panel.classList.toggle('active');
    }

    function openModal(img) {
        document.getElementById('modalImage').src = img.src;
        document.getElementById('imageModal').style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('imageModal').style.display = 'none';
    }

    function filterProducts() {
        let input = document.getElementById('keywordFilter').value.toLowerCase();
        let productCards = document.querySelectorAll('.product-card');
        productCards.forEach(card => {
            let keyword = card.getAttribute('data-keyword');
            card.style.display = keyword.includes(input) ? 'flex' : 'none';
        });
    }
</script>

</body>
</html>

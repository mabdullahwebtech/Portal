<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Detail</title>
      <link rel="icon" href="data:,">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4cc9f0;
            --text-color: #2b2d42;
            --light-bg: #f8f9fa;
            --card-shadow: 0 10px 30px -15px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--light-bg);
            color: var(--text-color);
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            max-width: 900px;
            width: 100%;
            margin: 20px auto;
            animation: fadeIn 0.5s ease-out;
        }

        .product-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            transition: var(--transition);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px -10px rgba(0, 0, 0, 0.15);
        }

        .product-header {
            padding: 25px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            text-align: center;
            position: relative;
        }

        .product-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }

        /* Enhanced Image Container */
        .product-image-container {
            margin: -50px auto 30px;
            width: 500px;
            height: 500px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 15px 35px -10px rgba(0, 0, 0, 0.2);
            border: 5px solid white;
            position: relative;
            z-index: 2;
            transition: var(--transition);
            cursor: zoom-in;
        }

        .product-image-container.enlarged {
            position: top;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1000;
            margin: 0;
            border-radius: 0;
            border: none;
            background: rgba(0,0,0,0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: zoom-out;
        }

        .product-image-container.enlarged img {
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
        }

        .product-image-container:hover {
            transform: scale(1.02);
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .product-body {
            padding: 25px;
        }

        .detail-row {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            padding: 12px 15px;
            background-color: rgba(248, 249, 250, 0.5);
            border-radius: 10px;
            transition: var(--transition);
            position: relative;
        }

        .detail-row:hover {
            background-color: rgba(67, 97, 238, 0.05);
            transform: translateX(5px);
        }

        .detail-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #6c757d;
            min-width: 80px;
        }

        .detail-value {
            flex-grow: 1;
            font-size: 0.95rem;
            padding-right: 10px;
            word-break: break-word;
        }

        /* Link styling */
        .link-value {
            color: var(--primary-color);
            text-decoration: underline;
            font-size: 0.85rem;
            word-break: break-all;
        }

        /* Combined limit/description row */
        .combined-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        .limit-badge {
            background-color: #f72585;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            animation: pulse 2s infinite;
        }

        .description-text {
            font-size: 0.9rem;
            color: #495057;
            flex-grow: 1;
            margin-left: 15px;
        }

        .copy-btn {
            background: none;
            border: none;
            color: var(--primary-color);
            cursor: pointer;
            font-size: 1rem;
            padding: 5px;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .copy-btn:hover {
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--secondary-color);
        }

        .badge-animated {
            animation: pulse 2s infinite;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }

        .badge-country {
            background-color: #4cc9f0;
            color: white;
        }

        .action-btn {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            width: 100%;
            margin-top: 20px;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        .action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
            color: white;
        }

        .info-section {
            margin-top: 25px;
            padding: 20px;
            background-color: rgba(248, 249, 250, 0.7);
            border-radius: 12px;
            border-left: 4px solid var(--primary-color);
        }

        .info-title {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .info-title i {
            margin-right: 10px;
        }

        .info-content {
            font-size: 0.9rem;
            color: #495057;
        }

        .tooltip-inner {
            background-color: var(--primary-color);
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 0.8rem;
        }

        .bs-tooltip-auto[data-popper-placement^=top] .tooltip-arrow::before, 
        .bs-tooltip-top .tooltip-arrow::before {
            border-top-color: var(--primary-color);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .product-header {
                padding: 20px 15px;
            }
            
            .product-image-container {
                width: 100%;
                height: 300px;
                margin-top: -30px;
            }
            
            .product-body {
                padding: 20px 15px;
            }
            
            .detail-row {
                flex-direction: column;
                align-items: flex-start;
                padding: 15px;
            }
            
            .detail-label {
                margin-bottom: 5px;
            }
            
            .detail-value {
                width: 100%;
            }
            
            .copy-btn {
                position: absolute;
                right: 10px;
                top: 50%;
                transform: translateY(-50%);
            }
            
            .combined-row {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .limit-badge {
                margin-bottom: 8px;
            }
            
            .description-text {
                margin-left: 0;
            }
        }

        /* Toast notification */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1100;
        }

        .toast {
            background-color: var(--primary-color);
            color: white;
            border-radius: 8px;
            padding: 12px 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            animation: slideIn 0.3s, fadeOut 0.5s 2.5s forwards;
        }

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }

        .toast i {
            margin-right: 10px;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="product-card">
        <div class="product-header">
            <h1 class="product-title">Product Details</h1>
        </div>
        
        <div class="product-image-container" id="imageContainer">
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-image" id="productImage">
        </div>
        
        <div class="product-body">
            <!-- Detail Rows with Copy Icons -->
            <div class="detail-row">
                <span class="detail-label">Keyword</span>
                <span class="detail-value" id="keyword-value">{{ $product->keyword }}</span>
                <button class="copy-btn" onclick="copyToClipboard('keyword-value')" data-bs-toggle="tooltip" data-bs-placement="top" title="Copy">
                    <i class="far fa-copy"></i>
                </button>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Link</span>
                <span class="detail-value">
                    <a href="{{ $product->link }}" class="link-value" id="link-value" target="_blank">{{ $product->link }}</a>
                </span>
                <button class="copy-btn" onclick="copyToClipboard('link-value')" data-bs-toggle="tooltip" data-bs-placement="top" title="Copy">
                    <i class="far fa-copy"></i>
                </button>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Sold By</span>
                <span class="detail-value" id="sold-by-value">{{ $product->sold_by }}</span>
                <button class="copy-btn" onclick="copyToClipboard('sold-by-value')" data-bs-toggle="tooltip" data-bs-placement="top" title="Copy">
                    <i class="far fa-copy"></i>
                </button>
            </div>
            
            <!--<div class="detail-row">-->
                <!--<span class="detail-label">Market</span>-->
                <!--<span class="detail-value">{{ $product->market }}</span>-->
            <!--</div>-->
            
            <!-- Combined Limit and Description Row -->
            <div class="detail-row">
                <span class="detail-label">Description</span>
                <div class="combined-row">
                    <!--<span class="limit-badge">Limit: {{ $product->quantity }}</span>-->
                    <span class="description-text">{{ $product->description }}</span>
                </div>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Country</span>
                <span class="detail-value">
                    <span class="badge-animated badge-country">US</span>
                </span>
            </div>
            
            <a href="{{ $product->link }}" class="action-btn" target="_blank">
                <i class="fas fa-shopping-cart"></i> Place Order
            </a>
            
            <!-- Information Sections -->
          
         
        </div>
    </div>
</div>

<!-- Toast Notification Container -->
<div class="toast-container" id="toastContainer"></div>

<!-- Bootstrap & Popper JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Image zoom functionality
    const imageContainer = document.getElementById('imageContainer');
    const productImage = document.getElementById('productImage');
    
    imageContainer.addEventListener('click', function() {
        if (imageContainer.classList.contains('enlarged')) {
            imageContainer.classList.remove('enlarged');
        } else {
            imageContainer.classList.add('enlarged');
        }
    });

    // Close enlarged image when clicking outside
    document.addEventListener('click', function(e) {
        if (imageContainer.classList.contains('enlarged') && !imageContainer.contains(e.target)) {
            imageContainer.classList.remove('enlarged');
        }
    });

    // Copy to clipboard function with toast notification
    function copyToClipboard(elementId) {
        const element = document.getElementById(elementId);
        const text = element.innerText;
        
        navigator.clipboard.writeText(text).then(() => {
            showToast('Copied to clipboard!');
        }).catch(err => {
            console.error('Failed to copy: ', err);
            showToast('Failed to copy', true);
        });
    }

    // Show toast notification
    function showToast(message, isError = false) {
        const toastContainer = document.getElementById('toastContainer');
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.innerHTML = `
            <i class="fas ${isError ? 'fa-times-circle' : 'fa-check-circle'}"></i>
            <span>${message}</span>
        `;
        
        toastContainer.appendChild(toast);
        
        // Remove toast after animation
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }

    // Animate badges on hover
    const badges = document.querySelectorAll('.badge-animated, .limit-badge');
    badges.forEach(badge => {
        badge.addEventListener('mouseenter', () => {
            badge.style.animation = 'pulse 0.5s infinite';
        });
        badge.addEventListener('mouseleave', () => {
            badge.style.animation = 'pulse 2s infinite';
        });
    });
</script>

</body>
</html>
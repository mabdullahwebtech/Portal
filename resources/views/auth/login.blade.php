<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="data:,">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Free Product Exchange | Review & Earn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #ff9900; /* Amazon-like color */
            --secondary: #232f3e; /* Walmart blue-ish */
            --walmart: #0071ce;
            --amazon: #ff9900;
            --tiktok: #000000;
            --ebay: #0064d2;
            --light-bg: #f8f9fa;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--light-bg);
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-image: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), 
                              url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="%23f3f3f3"/><path d="M0,0 L100,100 M100,0 L0,100" stroke="%23eaeaea" stroke-width="1"/></svg>');
        }
        
        /* Header Styles */
        header {
            background: var(--secondary);
            color: #fff;
            padding: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .logo {
            font-weight: 800;
            font-size: 1.8rem;
            background: linear-gradient(45deg, var(--amazon), var(--walmart));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .nav-link {
            color: #fff !important;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 8px 15px !important;
            border-radius: 4px;
        }
        
        .nav-link:hover, .nav-link.active {
            background: rgba(255,255,255,0.1);
        }
        
        .whats-new-btn {
            background: linear-gradient(45deg, var(--amazon), var(--walmart));
            color: white;
            border: none;
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .whats-new-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        /* Hero Section */
        .hero-section {
            padding: 60px 15px;
            background: linear-gradient(135deg, var(--secondary), #111);
            color: #fff;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="80" height="80" x="10" y="10" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="2"/></svg>');
            background-size: 100px;
            opacity: 0.5;
        }
        
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        
        .hero-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 20px;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        .platform-badges {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 30px 0;
            flex-wrap: wrap;
        }
        
        .platform-badge {
            background: rgba(255,255,255,0.1);
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        /* Login Card */
        .login-card {
            background: #fff;
            color: #333;
            border-radius: 12px;
            padding: 25px;
            max-width: 400px;
            width: 100%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin: 0 auto;
        }
        
        .login-card h3 {
            font-weight: 700;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .form-control {
            height: 50px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }
        
        .btn-login {
            background: var(--primary);
            color: #fff;
            font-weight: 600;
            transition: all 0.3s ease;
            height: 50px;
            border-radius: 8px;
            border: none;
        }
        
        .btn-login:hover {
            background: #e68a00;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(255,153,0,0.4);
        }
        
        /* Features Section */
        .features-section {
            padding: 60px 0;
            background: #fff;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 40px;
            font-weight: 700;
            color: var(--secondary);
        }
        
        .feature-card {
            background: var(--light-bg);
            border-radius: 12px;
            padding: 25px;
            height: 100%;
            transition: all 0.3s ease;
            border: 1px solid #eee;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: var(--primary);
        }
        
        /* Products Section */
        .products-section {
            padding: 60px 0;
            background: var(--light-bg);
        }
        
        .product-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .product-image {
            height: 200px;
            background-color: #f5f5f5;
            background-position: center;
            background-size: cover;
        }
        
        .product-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .amazon-badge {
            background: var(--amazon);
            color: white;
        }
        
        .walmart-badge {
            background: var(--walmart);
            color: white;
        }
        
        .ebay-badge {
            background: var(--ebay);
            color: white;
        }
        
        .tiktok-badge {
            background: var(--tiktok);
            color: white;
        }
        
        /* How it works */
        .how-it-works {
            padding: 60px 0;
            background: #fff;
        }
        
        .step-card {
            text-align: center;
            padding: 30px 20px;
            border-radius: 12px;
            background: var(--light-bg);
            height: 100%;
        }
        
        .step-number {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin: 0 auto 20px;
        }
        
        /* Referral Section */
        .referral-section {
            padding: 60px 0;
            background: linear-gradient(135deg, var(--secondary), #111);
            color: white;
            text-align: center;
        }
        
        /* Footer */
        footer {
            background: var(--secondary);
            padding: 40px 0 20px;
            color: #fff;
        }
        
        .footer-title {
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 1.2rem;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 10px;
        }
        
        .footer-links a {
            color: #ddd;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer-links a:hover {
            color: var(--primary);
            padding-left: 5px;
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
        }
        
        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }
        
        .copyright {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            text-align: center;
            font-size: 0.9rem;
            color: #aaa;
        }
        
        /* Popup Modal */
        .modal-content {
            border-radius: 16px;
            overflow: hidden;
            border: none;
        }
        
        .modal-header {
            background: linear-gradient(45deg, var(--amazon), var(--walmart));
            color: white;
            border: none;
        }
        
        .btn-close {
            filter: invert(1);
        }
        
        .country-flag {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 8px;
        }
        
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .platform-badges {
                flex-direction: column;
                align-items: center;
            }
            
            .login-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">Giveaway</div>
                <div class="d-flex align-items-center">
                    <button class="btn whats-new-btn me-3" data-bs-toggle="modal" data-bs-target="#whatsNewModal">
                        <i class=""></i>What's New
                    </button>
                  
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">Get Free Products in Exchange for Reviews</h1>
            <p class="hero-subtitle">Join thousands of reviewers receiving free products from Walmart, TikTok, Amazon, and eBay. Available in USA, UK, and Canada.</p>
            
            <!--<div class="platform-badges">-->
            <!--    <div class="platform-badge"><i class="fab fa-amazon"></i> Amazon</div>-->
            <!--    <div class="platform-badge"><i class="fas fa-store"></i> Walmart</div>-->
            <!--    <div class="platform-badge"><i class="fab fa-tiktok"></i> TikTok</div>-->
            <!--    <div class="platform-badge"><i class="fab fa-ebay"></i> eBay</div>-->
            <!--</div>-->
            
            <div class="login-card">
                <h3>Login!</h3>
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <button type="submit" class="btn btn-login w-100 mb-3">Login</button>
                    <p class="text-center">
                        Don't Have an account? 
                        <button type="button" class="btn btn-success btn-sm" onclick="window.location='{{ route('register') }}'">Sign Up</button>
                    </p>
                </form>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title">Why Choose Giveaway?</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-gift"></i>
                        </div>
                        <h4>Free Products</h4>
                        <p>Receive high-quality products from top retailers completely free in exchange for your honest review.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-globe-americas"></i>
                        </div>
                        <h4>Multiple Countries</h4>
                        <p>Available to users in the United States, United Kingdom, and Canada with more countries coming soon.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <h4>Earn Commission</h4>
                        <p>Refer friends and earn commission on their review activities. The more you refer, the more you earn!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <!--<section class="products-section">-->
    <!--    <div class="container">-->
    <!--        <h2 class="section-title">Available Products</h2>-->
    <!--        <div class="row g-4">-->
    <!--            <div class="col-md-3 col-sm-6">-->
    <!--                <div class="product-card">-->
    <!--                    <div class="product-image" style="background-color: #f5f5f5;"></div>-->
    <!--                    <div class="product-badge amazon-badge">Amazon</div>-->
    <!--                    <div class="p-3">-->
    <!--                        <h5>Smart Home Device</h5>-->
    <!--                        <p class="text-muted">Voice-controlled assistant with premium sound</p>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="col-md-3 col-sm-6">-->
    <!--                <div class="product-card">-->
    <!--                    <div class="product-image" style="background-color: #f5f5f5;"></div>-->
    <!--                    <div class="product-badge walmart-badge">Walmart</div>-->
    <!--                    <div class="p-3">-->
    <!--                        <h5>Kitchen appliance</h5>-->
    <!--                        <p class="text-muted">Multi-function air fryer and oven combo</p>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="col-md-3 col-sm-6">-->
    <!--                <div class="product-card">-->
    <!--                    <div class="product-image" style="background-color: #f5f5f5;"></div>-->
    <!--                    <div class="product-badge ebay-badge">eBay</div>-->
    <!--                    <div class="p-3">-->
    <!--                        <h5>Fitness Tracker</h5>-->
    <!--                        <p class="text-muted">Waterproof activity tracker with heart rate monitor</p>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="col-md-3 col-sm-6">-->
    <!--                <div class="product-card">-->
    <!--                    <div class="product-image" style="background-color: #f5f5f5;"></div>-->
    <!--                    <div class="product-badge tiktok-badge">TikTok</div>-->
    <!--                    <div class="p-3">-->
    <!--                        <h5>Beauty Product</h5>-->
    <!--                        <p class="text-muted">Viral skincare set with natural ingredients</p>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->

    <!-- How It Works -->
    <section class="how-it-works">
        <div class="container">
            <h2 class="section-title">How It Works</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h4>Sign Up</h4>
                        <p>Create your free account and complete your profile with your preferences.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h4>Get Matched</h4>
                        <p>Choose Products and Get Free First Place Order and Then submit order and your paypal and After Review Get Refund in paypal.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h4>Review & Earn</h4>
                        <p>Receive your free product, leave review, and earn rewards!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Referral Section -->
    <section class="referral-section">
        <div class="container">
            <h2 class="section-title" style="color: white;">Earn Through Referrals</h2>
            <p class="mb-4">Refer friends and earn commission on their review activities. The more you refer, the more you earn!</p>
            <button class="btn btn-light btn-lg">
                <i class="fas fa-user-friends me-2"></i>Invite Friends Now
            </button>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="footer-title">Giveaway</h5>
                    <p>Get free products from top retailers in exchange for your honest reviews. Available in USA, UK, and Canada.</p>
                    <div class="social-icons">
                        <a href="https://wa.me/923284708433" class="social-icon">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="mailto:ammeliaasta@gmail.com" class="social-icon">
                            <i class="fas fa-envelope"></i>
                        </a>
                        <a href="https://www.instagram.com/direct/t/17846587110475898/" class="social-icon">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
                <div class="col-md-2 mb-4">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="https://wa.me/923284708433">Home</a></li>
                        <li><a href="https://getgiveawayproducts.com/seeproducts">Products</a></li>
                        <li><a href="https://getgiveawayproducts.com/about">How It Works</a></li>
                        <li><a href="https://wa.me/923284708433">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 class="footer-title">Countries</h5>
                    <ul class="footer-links">
                        <li><i class="fas fa-flag-usa"></i> United States</li>
                        <li><i class="fas fa-flag-uk"></i> United Kingdom</li>
                        <li><i class="fas fa-flag"></i> Canada</li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 class="footer-title">Retailers</h5>
                    <ul class="footer-links">
                        <li><i class="fab fa-amazon"></i> Amazon</li>
                        <li><i class="fas fa-store"></i> Walmart</li>
                        <li><i class="fab fa-tiktok"></i> TikTok Shop</li>
                        <li><i class="fab fa-ebay"></i> eBay</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 Giveaway. All rights reserved. | <a href="https://wa.me/923284708433">Privacy Policy</a> | <a href="https://wa.me/923284708433">Terms of Service</a></p>
                <p>Get unlimited free products in exchange for reviews on Walmart, Amazon, TikTok, and eBay products.</p>
            </div>
        </div>
    </footer>

    <!-- What's New Modal -->
    <div class="modal fade" id="whatsNewModal" tabindex="-1" aria-labelledby="whatsNewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="whatsNewModalLabel"><i class="fas fa-gift me-2"></i>What's New</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h4 class="mb-4">Latest Opportunities</h4>
                    
                    <div class="mb-4">
                        <h5><i class="fab fa-amazon me-2" style="color: #ff9900;"></i>Amazon Product Testing</h5>
                        <p>We've partnered with Amazon Seller to offer exclusive product testing opportunities.</p>
                        <ul>
                            <li>Keep the products and give Review</li>
                            <li>Full Refund</li>
                            <li>Available in all supported countries</li>
                        </ul>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="fas fa-store me-2" style="color: #0071ce;"></i>Walmart Freebies</h5>
                        <p>New Walmart products added If you want then contact with us</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="fab fa-tiktok me-2"></i>TikTok Shop Viral Products</h5>
                        <p>Share your opinion We will add soon.</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="fas fa-money-bill-wave me-2" style="color: #28a745;"></i>Enhanced Referral Program</h5>
                        <p>Now earn 15% commission on your referrals' review activities, up from 10%. Plus get bonus gifts for every 5 successful referrals.</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="fas fa-globe me-2" style="color: #17a2b8;"></i>New Countries Added</h5>
                        <p>Now available in Canada! United States and United Kingdom still supported with more countries coming soon.</p>
                        <div class="d-flex gap-2 mt-2">
                            <span class="badge bg-primary">USA</span>
                            <span class="badge bg-info">UK</span>
                            <span class="badge bg-success">Canada</span>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>How it works</h6>
                        <p class="mb-0">1. Sign up and complete your profile<br>
                        2. Choose products<br>
                        3. Receive products <br>
                        4. Leave reviews on the retailer's website<br>
                        5. Get Refund in Your Paypal</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Join Now</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Automatically show the modal when the page loads
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                var whatsNewModal = new bootstrap.Modal(document.getElementById('whatsNewModal'));
                whatsNewModal.show();
            }, 20000000); // Show after 2 seconds
        });
    </script>
</body>
</html>
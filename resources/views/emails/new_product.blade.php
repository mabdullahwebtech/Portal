<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>🎁 Claim Your Free Amazon Product Today!</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background: #f5f5f5;
            color: #333;
            padding: 0;
            margin: 0;
            line-height: 1.6;
        }

        .container {
            max-width: 600px;
            background: #ffffff;
            margin: 20px auto;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #ff8a00, #ff5e00);
            color: white;
            padding: 25px;
            text-align: center;
        }

        h1 {
            margin: 0;
            font-size: 24px;
        }

        .content {
            padding: 25px;
        }

        .product-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            background: #fafafa;
        }

        .product-image {
            width: 100%;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .product-title {
            font-size: 18px;
            font-weight: bold;
            margin: 10px 0;
            color: #333;
        }

        .product-price {
            color: #ff5e00;
            font-weight: bold;
            font-size: 16px;
        }

        .action-button {
            display: inline-block;
            padding: 12px 25px;
            margin: 15px 0;
            background: #ff5e00;
            color: white !important;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            text-align: center;
            transition: all 0.3s ease;
            width: 100%;
            box-sizing: border-box;
        }

        .action-button:hover {
            background: #e05500;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(255, 94, 0, 0.2);
        }

        .link-box {
            background: #f0f8ff;
            border-left: 4px solid #4a90e2;
            padding: 12px 15px;
            margin: 15px 0;
            border-radius: 0 4px 4px 0;
            word-break: break-all;
        }

        .link-box a {
            color: #4a90e2;
            text-decoration: none;
            font-weight: 500;
        }

        .social-buttons {
            margin: 30px 0 20px;
            text-align: center;
        }

        .social-button {
            display: inline-block;
            padding: 12px 25px;
            margin: 10px 15px;
            border-radius: 4px;
            color: white !important;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
            min-width: 180px;
        }

        .whatsapp-button {
            background-color: #25D366;
        }

        .instagram-button {
            background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
        }

        .social-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .website-link {
            text-align: center;
            margin: 25px 0;
        }

        .website-link a {
            color: #ff5e00;
            font-weight: bold;
            text-decoration: none;
        }

        .footer {
            background: #f5f5f5;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #888;
        }

        .disclaimer {
            font-size: 11px;
            color: #999;
            margin-top: 20px;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎁 Exclusive Free Amazon Product!</h1>
            <p>Get yours today - no strings attached!</p>
        </div>

        <div class="content">
            <p>Dear Reviewer,</p>
            
            <p>We're thrilled to offer you a <strong>COMPLETELY FREE</strong> Amazon product from our premium collection. This is our way of saying thank you for being part of our review community!</p>
            
         

            <div class="product-card">
                <img src="{{ $productImage }}" alt="{{ $productName }}" class="product-image">
                <div class="product-title">{{ $productName }}</div>
                <div class="product-price">FREE for Verified Reviewers</div>
                <p>⏳ Only a few left - Claim yours now before they're gone!</p>
                
                <div class="link-box">
                    <strong>Amazon Product Link:</strong><br>
                    <a href="{{ $productLink }}" target="_blank">{{ $productLink }}</a>
                </div>
                
                <a href="{{ $productLink }}" class="action-button" target="_blank">View Details On Amazon</a>
            </div>

            <div class="link-box">
                <strong>View All Available Free Products:</strong><br>
                <a href="{{ $websiteUrl }}" target="_blank">{{ $websiteUrl }}</a>
            </div>
            
            <div class="link-box">
                <strong>Our Official Website:</strong><br>
                <a href="https://getgiveawayproducts.com" target="_blank">https://getgiveawayproducts.com</a>
            </div>

            <div class="social-buttons">
                <p><strong>Need assistance or have questions?</strong></p>
                <p>Contact us directly through:</p>
                <a href="https://wa.me/923284708433" class="social-button whatsapp-button" target="_blank">💬 WhatsApp Chat</a>
                <a href="https://www.instagram.com/amandashia61?igsh=MWtkaWtvMHN5em1oZw==" class="social-button instagram-button" target="_blank">📸 Instagram DM</a>
            </div>

            <div class="disclaimer">
                <p>You're receiving this email because you opted in for free product offers from instagram within last 2 years. If you no longer wish to receive these emails, please <a href="https://getgiveawayproducts.com" style="color:#888;">unsubscribe here</a>.</p>
                <p>© 2023 GetGiveawayProducts.com. All rights reserved.<br>
                123 Business Ave, Suite 100, San Francisco, CA 94107</p>
            </div>
        </div>
    </div>
</body>
</html>
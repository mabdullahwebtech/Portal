@extends('layouts.dashboard')

@section('content')

<!-- Mobile Navigation Bar -->
<div class="mobile-nav-container">
    <div class="mobile-nav">
        <a href="{{ route('pm.dashboard') }}" class="nav-item active" data-tab="home">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="{{ route('pm.products') }}" class="nav-item" data-tab="products">
            <i class="fas fa-box-open"></i>
            <span>Products</span>
        </a>
        <a href="{{ route('pm.orders') }}" class="nav-item" data-tab="orders">
            <i class="fas fa-shopping-cart"></i>
            <span>Orders</span>
        </a>
        <a href="{{ route('send-to-manager-form') }}" class="nav-item" data-tab="about">
            <i class="fas fa-comments"></i>
            <span>Support</span>
        </a>
    </div>
</div>

<!-- Main Content -->
<div class="mobile-app-container">
    <!-- Notification Bell -->
    <div class="notification-bell" id="notification-bell">
        <i class="fas fa-bell"></i>
        @if($notifications && count($notifications) > 0)
        <span class="notification-badge">{{ count($notifications) }}</span>
        @endif
    </div>

    <!-- Notification Popup -->
    <div id="notification-popup" class="notification-popup">
        <div class="notification-content">
            <div class="notification-header">
                <h4>Notifications</h4>
                <span class="close-notification">&times;</span>
            </div>
            <ul id="notification-list"></ul>
        </div>
    </div>

  <div class="profile-card">
    <div class="profile-header">
        <div class="avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
        </div>
        <div class="profile-info">
            <h3>{{ auth()->user()->name }}</h3>
            <p>Member since {{ auth()->user()->created_at->format('M Y') }}</p>
            
            <!-- Contact Buttons -->
            <div class="contact-buttons mt-2">
                <a href="https://wa.me/923284708433" class="btn btn-sm btn-success whatsapp-btn" target="_blank">
                    <i class="fab fa-whatsapp me-1"></i> WhatsApp
                </a>
                <a href="mailto:ammeliaasta@gmail.com" class="btn btn-sm btn-primary email-btn ms-2">
                    <i class="fas fa-envelope me-1"></i> Email
                </a>
            </div>
        </div>
    </div>
    <div class="profile-stats">
        <div class="stat-item">
            <span class="stat-value">{{ $totalOrders }}</span>
            <span class="stat-label">Total Orders</span>
        </div>
        <div class="stat-item">
            <span class="stat-value">{{ $refundedOrders }}</span>
            <span class="stat-label">Refunded</span>
        </div>
        <div class="stat-item">
            <span class="stat-value">{{ $availableProducts }}</span>
            <span class="stat-label">Products</span>
        </div>
    
    </div>
</div>
    

    <!-- Balance Card -->
    <div class="balance-card">
        <div class="balance-header">
            <span>Earned Commission by Referrals</span>
            <i class="fas fa-wallet"></i>
        </div>
       <div class="balance-amount">${{ number_format($commission, 2) }}</div>

        <div class="balance-actions">
          <button class="btn-withdraw" onclick="window.location='{{ route('withdraw.index') }}'">Withdraw</button>

            <button class="btn-guide" id="guide-animator">
                <i class="fas fa-question-circle"></i> Referral Link
                <span class="pulse-animation"></span>
            </button>
        </div>
    </div>

    <!-- Quick Actions -->
    <!--<div class="quick-actions">-->
    <!--    <div class="action-item" onclick="showRules()">-->
    <!--        <div class="action-icon rules-icon">-->
    <!--            <i class="fas fa-scroll"></i>-->
    <!--        </div>-->
    <!--        <span>Rules</span>-->
    <!--    </div>-->
    <!--    <div class="action-item" onclick="window.location.href='{{ route('pm.products') }}'">-->
    <!--        <div class="action-icon">-->
    <!--            <i class="fas fa-box-open"></i>-->
    <!--        </div>-->
    <!--        <span>Products</span>-->
    <!--    </div>-->
    <!--    <div class="action-item" onclick="window.location.href='{{ route('pm.orders') }}'">-->
    <!--        <div class="action-icon">-->
    <!--            <i class="fas fa-shopping-cart"></i>-->
    <!--        </div>-->
    <!--        <span>Orders</span>-->
    <!--    </div>-->
    <!--    <div class="action-item" onclick="window.location.href='{{ route('pm.refunded', ['status' => 'refunded']) }}'">-->
    <!--        <div class="action-icon">-->
    <!--            <i class="fas fa-undo-alt"></i>-->
    <!--        </div>-->
    <!--        <span>Refunds</span>-->
    <!--    </div>-->
    <!--</div>-->

    <!-- Rules Panel (Initially hidden) -->
    <div id="rules-panel" class="rules-panel">
        <div class="rules-header">
            <h4>Rules & Guidelines</h4>
            <i class="fas fa-times close-rules" onclick="hideRules()"></i>
        </div>
        <div class="rules-content">
            <div class="rule-item">
                <div class="rule-icon">🛒</div>
                <p>Place Order and Submit on Your Favourite Product.</p>
            </div>
            <div class="rule-item">
                <div class="rule-icon">💸</div>
                <p>To Get <span>Refund</span>, Upload a <span>Review</span> Image.</p>
            </div>
            <div class="rule-item">
                <div class="rule-icon">⏳</div>
                <p>Wait for <span>3 to 4 working days</span> for processing.</p>
            </div>
            <div class="rule-item">
                <div class="rule-icon">📩</div>
                <p>For More Information, DM to Customer Care.</p>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card" onclick="window.location.href='{{ route('pm.ordered') }}'">
            <div class="stat-icon" style="background: rgba(255, 193, 7, 0.1);">
                <i class="fas fa-clipboard-list" style="color: #ffc107;"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $totalOrders }}</span>
                <span class="stat-label"> Orderes</span>
            </div>
            
        

        </div>
        
          <div class="stat-card" onclick="window.location.href='{{ route('pm.ordered') }}'">
               <div class="stat-icon" style="background: rgba(255, 193, 7, 0.1);">
                <i class="fas fa-user-friends" style="font-size: 1.5rem; color: #4caf50;"></i>
                 </div>
           <div class="stat-info">
  
    <span class="stat-value">{{ $Referral }}</span>
    <span class="stat-label"> Referrals</span>
</div>
     </div>
            
        <div class="stat-card" onclick="window.location.href='{{ route('pm.orders', ['status' => 'delivered']) }}'">
            <div class="stat-icon" style="background: rgba(102, 16, 242, 0.1);">
                <i class="fas fa-check-circle" style="color: green;"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $refundedOrders }}</span>
                <span class="stat-label">Refunded</span>
            </div>
        </div>
        
         <div class="stat-card" onclick="window.location.href='{{ route('pm.ordered') }}'">
            <div class="stat-icon"style="background: rgba(102, 16, 242, 0.1);">
                <i class="fas fa-box-open" style="color: #ffc107;"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $availableProducts }}</span>
                <span class="stat-label">Products</span>
            </div>
        </div>
        
         <div class="stat-card" onclick="window.location.href='{{ route('pm.orders', ['status' => 'delivered']) }}'">
            <div class="stat-icon" style="background: rgba(23, 162, 184, 0.1);">
                <i class="fas fa-shopping-cart" style="color: red"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $orderedOrders }}</span>
                <span class="stat-label">Ordered</span>
            </div>
        </div>
        
         <div class="stat-card" onclick="window.location.href='{{ route('pm.orders', ['status' => 'delivered']) }}'">
            <div class="stat-icon" style="background: rgba(102, 16, 242, 0.1);">
                <i class="fas fa-truck" style="color: #6610f2;"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $deliverdOrders }}</span>
                <span class="stat-label">Delivered</span>
            </div>
        </div>
        
         <div class="stat-card" onclick="window.location.href='{{ route('pm.orders', ['status' => 'delivered']) }}'">
            <div class="stat-icon" style="background: rgba(255, 193, 7, 0.1);">
                <i class="fas fa-pause" style="color: #6610f2;"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $onholdOrders }}</span>
                <span class="stat-label">OnHold</span></span>
            </div>
        </div>
        <div class="stat-card" onclick="window.location.href='{{ route('pm.reviewed', ['status' => 'reviewed']) }}'">
            <div class="stat-icon" style="background: rgba(23, 162, 184, 0.1);">
                <i class="fas fa-star" style="color: #17a2b8;"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $reviewedOrders }}</span>
                <span class="stat-label">Reviewed</span>
            </div>
        </div>
        <div class="stat-card" onclick="window.location.href='{{ route('pm.refunded', ['status' => 'refunded']) }}'">
            <div class="stat-icon" style="background: rgba(108, 117, 125, 0.1);">
                <i class="fas fa-times-circle" style="color: #6c757d;"></i>
            </div>
            <div class="stat-info">
                <span class="stat-value">{{ $canceledOrders }}</span>
                <span class="stat-label">Canceled</span>
            </div>
        </div>
    </div>

    <!-- Guide Modal -->
  <div id="guide-modal" class="guide-modal">
    <div class="guide-modal-content">
        <span class="guide-close-btn">&times;</span>
        <div class="guide-header">
            <h3>Referral & Free Products</h3>
        </div>
        <div class="guide-tabs">
            <button class="guide-tab-btn active" data-tab="referral">Referral</button>
            <button class="guide-tab-btn" data-tab="free-products">Free Products</button>
        </div>
        <div class="guide-tab-content">
            <div id="referral-tab" class="tab-pane active">
                <h4>How to Earn Referral Commissions</h4>
                <ol>
                    <li>Share your unique referral link with friends When they sign up they become your referral</li>
                   
                    <li>You will get 5$ when your referral place first order</li>
                    <li>Commission is credited to your Paypal</li>
                    <li>Minimum withdrawal amount is $20</li>
                </ol>
                <div class="referral-link-box">
                    <p>Your Referral Link:</p>
                    <div class="link-container">
                        <input type="text" id="referral-link" value=" {{$user->referral_link}}" readonly>
                        <button onclick="copyReferralLink()">Copy</button>
                    </div>
                </div>
            </div>
            <div id="free-products-tab" class="tab-pane">
                <h4>How to Get Free Products</h4>
                <ol>
                    <li>Place Order and Submit on Your Favourite Product.</li>
                    <li>  <p>To Get <span>Refund</span>, Upload a <span>Review</span> Image.</p></li>
                    <li> <p>Wait for <span>3 to 4 working days</span> for processing.</p></li>
                    <li> <p>For More Information, DM to Customer Care.</p></li>
                   
                </ol>
                
                <div id="rules-panel" class="rules-panel">
                    <h4>Rules & Guidelines</h4>
                    <div class="rule-item">
                        <div class="rule-icon">🛒</div>
                        <p>Place Order and Submit on Your Favourite Product.</p>
                    </div>
                    <div class="rule-item">
                        <div class="rule-icon">💸</div>
                        <p>To Get <span>Refund</span>, Upload a <span>Review</span> Image.</p>
                    </div>
                    <div class="rule-item">
                        <div class="rule-icon">⏳</div>
                        <p>Wait for <span>3 to 4 working days</span> for processing.</p>
                    </div>
                    <div class="rule-item">
                        <div class="rule-icon">📩</div>
                        <p>For More Information, DM to Customer Care.</p>
                    </div>
                </div>
                
                <div class="progress-container">
                    <p>Your progress to free product:</p>
                    <div class="progress-bar">
                        <div class="progress" style="width: {{ min(($totalOrders/5)*100, 100) }}%"></div>
                        <span>{{ $totalOrders }}/5 orders completed</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <!-- Withdraw Options Modal -->
    <div id="withdraw-modal" class="withdraw-modal">
        <div class="withdraw-modal-content">
            <span class="withdraw-close-btn">&times;</span>
            <h3>Withdraw Your Earnings</h3>
            <p>Available balance: <strong>$50.00</strong></p>
            
            <div class="withdraw-options">
                <div class="option-card" onclick="selectWithdrawOption('paypal')">
                    <div class="option-icon">
                        <i class="fab fa-paypal"></i>
                    </div>
                    <div class="option-info">
                        <h4>PayPal</h4>
                        <p>Processing time: 1-2 business days</p>
                    </div>
                    <div class="option-check">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                
                <div class="option-card" onclick="selectWithdrawOption('bank')">
                    <div class="option-icon">
                        <i class="fas fa-university"></i>
                    </div>
                    <div class="option-info">
                        <h4>Bank Transfer</h4>
                        <p>Processing time: 3-5 business days</p>
                    </div>
                    <div class="option-check">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                
                <div class="option-card" onclick="selectWithdrawOption('crypto')">
                    <div class="option-icon">
                        <i class="fab fa-bitcoin"></i>
                    </div>
                    <div class="option-info">
                        <h4>Crypto Wallet</h4>
                        <p>Processing time: Instant</p>
                    </div>
                    <div class="option-check">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
            
            <div class="withdraw-form" id="paypal-form">
                <h4>Enter PayPal Details</h4>
                <div class="form-group">
                    <label>PayPal Email</label>
                    <input type="email" placeholder="your@email.com">
                </div>
                <div class="form-group">
                    <label>Amount ($)</label>
                    <input type="number" value="50.00" min="20" max="50">
                </div>
                <button class="submit-withdraw">Submit Withdrawal Request</button>
            </div>
            
            <div class="minimum-notice">
                <i class="fas fa-info-circle"></i> Minimum withdrawal amount is $20.00
            </div>
        </div>
    </div>
</div>

@endsection

<style>

  /* Profile Card Styles */
    .profile-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.9);
    }

    .profile-header {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }

    .avatar {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 24px;
        margin-right: 15px;
        flex-shrink: 0;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .profile-info {
        flex: 1;
    }

    .profile-info h3 {
        margin: 0;
        font-size: 1.3rem;
        color: #2d3748;
        font-weight: 600;
    }

    .profile-info p {
        margin: 4px 0 0;
        color: #718096;
        font-size: 0.85rem;
    }

    /* Contact Buttons */
    .contact-buttons {
        display: flex;
        gap: 10px;
        margin-top: 12px;
    }

    .contact-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 4px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        flex: 1;
        max-width: 120px;
    }

    .contact-btn i {
        margin-right: 6px;
        font-size: 0.9rem;
    }

    .whatsapp {
        background-color: #25D366;
        color: white;
        border: 1px solid #25D366;
    }

    .whatsapp:hover {
        background-color: #128C7E;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(37, 211, 102, 0.3);
    }

    .email {
        background-color: #4285F4;
        color: white;
          margin-bottom: -10px;
        border: 1px solid #4285F4;
    }

    .email:hover {
        background-color: #3367D6;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(66, 133, 244, 0.3);
    }

    /* Profile Stats */
    .profile-stats {
        display: flex;
        justify-content: space-between;
        border-top: 1px solid #edf2f7;
        padding-top: 15px;
    }

    .stat-item {
        text-align: center;
        flex: 1;
    }

    .stat-value {
        display: block;
        font-weight: 700;
        font-size: 1.2rem;
        color: #4a5568;
    }

    .stat-label {
        display: block;
        font-size: 0.75rem;
        color: #718096;
        margin-top: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Responsive Adjustments */
    @media (max-width: 480px) {
        .contact-btn {
            padding: 8px 10px;
            margin-bottom: -10px;
            font-size: 0.75rem;
        }
        
        .contact-btn i {
            margin-right: 4px;
        }
    }


    /* Mobile App Container */
    .mobile-app-container {
        max-width: 500px;
        margin: 0 auto;
        padding: 15px;
        padding-bottom: 80px; /* Space for bottom nav */
        background-color: #f8f9fa;
        min-height: 100vh;
        position: relative;
    }
    
    /* Notification Bell */
    .notification-bell {
        position: absolute;
        top: 15px;
        right: 15px;
        width: 40px;
        height: 40px;
        background: #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        cursor: pointer;
        z-index: 10;
    }
    
    .notification-bell i {
        margin-left: 15px;
        color: #6e8efb;
        font-size: 18px;
    }
    
    .notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #ff4757;
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: bold;
    }
    
    /* Notification Popup */
    .notification-popup {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        display: none;
        justify-content: center;
        align-items: center;
    }
    
    .notification-content {
        background: white;
        border-radius: 15px;
        width: 90%;
        max-width: 400px;
        max-height: 80vh;
        overflow-y: auto;
        padding: 20px;
        position: relative;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        animation: slideUp 0.3s ease;
    }
    
    .notification-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    
    .notification-header h4 {
        margin: 0;
        color: #6e8efb;
    }
    
    .close-notification {
        font-size: 24px;
        cursor: pointer;
        color: #888;
    }
    
    #notification-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .notification-item {
        padding: 12px 0;
        border-bottom: 1px solid #f1f1f1;
    }
    
    .notification-item:last-child {
        border-bottom: none;
    }
    
    /* Mobile Navigation */
    .mobile-nav-container {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background: white;
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
        z-index: 100;
    }
    
    .mobile-nav {
        display: flex;
        justify-content: space-around;
        padding-top: 8px;
        /*padding: 6px 8px;*/
    }
    
    .nav-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none;
        color: #888;
        font-size: 12px;
        transition: all 0.3s ease;
    }
    
    .nav-item i {
        font-size: 20px;
        margin-bottom: 5px;
    }
    
    .nav-item.active {
        color: #6e8efb;
        transform: translateY(-5px);
    }
    
    .nav-item.active i {
        color: #6e8efb;
    }
    
    /* Profile Card */
    .profile-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        margin-top: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }
    
    .profile-header {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .avatar {
        /*margin-left: 15px;*/
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #6e8efb, #a777e3);
        border-radius: 50%;
        display: flex;
        align-items: right;
        justify-content: center;
        color: white;
        font-size: 24px;
        font-weight: bold;
        margin-right: 15px;
    }
    
    .profile-info h3 {
        margin: 0;
        color: #333;
        font-size: 18px;
    }
    
    .profile-info p {
        margin: 5px 0 0;
        color: #888;
        font-size: 14px;
    }
    
    .profile-stats {
        display: flex;
        justify-content: space-between;
        border-top: 1px solid #eee;
        padding-top: 15px;
    }
    
    .stat-item {
        text-align: center;
        flex: 1;
    }
    
    .stat-value {
        font-size: 18px;
        font-weight: bold;
        color: #6e8efb;
        display: block;
    }
    
    .stat-label {
        font-size: 12px;
        color: #888;
    }
    
    /* Balance Card */
    .balance-card {
        background: linear-gradient(135deg, #6e8efb, #a777e3);
        border-radius: 15px;
        padding: 20px;
        color: white;
        margin: 20px 0;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
    }
    
    .balance-card::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }
    
    .balance-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    
    .balance-header span {
        font-size: 14px;
        opacity: 0.9;
    }
    
    .balance-header i {
        font-size: 24px;
        opacity: 0.7;
    }
    
    .balance-amount {
        font-size: 32px;
        font-weight: bold;
        margin-bottom: 20px;
    }
    
    .balance-actions {
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }
    
    .btn-withdraw, .btn-guide {
        flex: 1;
        padding: 12px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-withdraw {
        background: white;
        color: #6e8efb;
    }
    
    .btn-guide {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }
    
    .btn-guide i {
        margin-right: 8px;
    }
    
    .pulse-animation {
        position: absolute;
        top: -5px;
        right: -5px;
        width: 20px;
        height: 20px;
        background: #ff4757;
        border-radius: 50%;
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% {
            transform: scale(0.8);
            opacity: 0.7;
        }
        70% {
            transform: scale(1.3);
            opacity: 0;
        }
        100% {
            transform: scale(0.8);
            opacity: 0;
        }
    }
    
    /* Quick Actions */
    .quick-actions {
        display: flex;
        justify-content: space-between;
        margin: 20px 0;
    }
    
    .action-item {
        background: white;
        border-radius: 12px;
        padding: 15px 10px;
        text-align: center;
        width: 23%;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    
    .action-item:hover {
        transform: translateY(-5px);
    }
    
    .action-icon {
        width: 40px;
        height: 40px;
        background: rgba(110, 142, 251, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        color: #6e8efb;
        font-size: 18px;
    }
    
    .rules-icon {
        background: rgba(255, 71, 87, 0.1);
        color: #ff4757;
    }
    
    .action-item span {
        font-size: 12px;
        color: #555;
        display: block;
    }
    
    /* Rules Panel */
    .rules-panel {
        background: white;
        border-radius: 15px;
        padding: 15px;
        margin: 20px 0;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        display: none;
        animation: slideDown 0.3s ease;
    }
    
    .rules-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    
    .rules-header h4 {
        margin: 0;
        color: #6e8efb;
    }
    
    .close-rules {
        font-size: 20px;
        color: #888;
        cursor: pointer;
    }
    
    .rule-item {
        display: flex;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #f1f1f1;
    }
    
    .rule-item:last-child {
        border-bottom: none;
    }
    
    .rule-icon {
        width: 30px;
        height: 30px;
        background: #f8f9fa;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 14px;
    }
    
    .rule-item p {
        margin: 0;
        font-size: 14px;
        color: #555;
        flex: 1;
    }
    
    .rule-item p span {
        color: #6e8efb;
        font-weight: 600;
    }
    
    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        margin: 20px 0;
    }
    
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 15px;
        display: flex;
        align-items: center;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 20px;
    }
    
    .stat-info {
        display: flex;
        flex-direction: column;
    }
    
    .stat-value {
        font-size: 18px;
        font-weight: bold;
        color: #333;
    }
    
    .stat-label {
        font-size: 12px;
        color: #888;
    }
    
    /* Guide Modal */
    .guide-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1001;
        justify-content: center;
        align-items: center;
    }
    
    .guide-modal-content {
        background: white;
        border-radius: 15px;
        width: 90%;
        max-width: 500px;
        max-height: 80vh;
        overflow-y: auto;
        padding: 20px;
        position: relative;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        animation: modalFadeIn 0.3s ease;
    }
    
    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .guide-close-btn {
        position: absolute;
        top: 15px;
        right: 20px;
        font-size: 24px;
        cursor: pointer;
        color: #888;
        transition: color 0.2s ease;
    }
    
    .guide-close-btn:hover {
        color: #333;
    }
    
    .guide-header h3 {
        margin-top: 0;
        color: #6e8efb;
        text-align: center;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .guide-tabs {
        display: flex;
        border-bottom: 1px solid #eee;
        margin-bottom: 20px;
    }
    
    .guide-tab-btn {
        padding: 10px 15px;
        background: none;
        border: none;
        cursor: pointer;
        font-weight: 600;
        color: #888;
        position: relative;
        transition: all 0.3s ease;
    }
    
    .guide-tab-btn.active {
        color: #6e8efb;
    }
    
    .guide-tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 0;
        width: 100%;
        height: 2px;
        background: #6e8efb;
    }
    
    .tab-pane {
        display: none;
    }
    
    .tab-pane.active {
        display: block;
    }
    
    .tab-pane h4 {
        margin-top: 0;
        color: #555;
    }
    
    .tab-pane ol {
        padding-left: 20px;
        line-height: 1.6;
    }
    
    .tab-pane li {
        margin-bottom: 10px;
    }
    
    .referral-link-box {
        margin-top: 25px;
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
    }
    
    .referral-link-box p {
        margin-top: 0;
        font-weight: 600;
        color: #555;
    }
    
    .link-container {
        display: flex;
    }
    
    .link-container input {
        flex: 1;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px 0 0 4px;
        font-size: 14px;
    }
    
    .link-container button {
        padding: 10px 15px;
        background: #6e8efb;
        color: white;
        border: none;
        border-radius: 0 4px 4px 0;
        cursor: pointer;
        transition: background 0.2s ease;
    }
    
    .link-container button:hover {
        background: #5a7df4;
    }
    
    .progress-container {
        margin-top: 25px;
    }
    
    .progress-container p {
        margin-top: 0;
        font-weight: 600;
        color: #555;
    }
    
    .progress-bar {
        height: 20px;
        background: #f1f1f1;
        border-radius: 10px;
        position: relative;
        overflow: hidden;
    }
    
    .progress {
        height: 100%;
        background: linear-gradient(to right, #6e8efb, #a777e3);
        border-radius: 10px;
        transition: width 0.5s ease;
    }
    
    .progress-bar span {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 12px;
        color: white;
        font-weight: bold;
    }
    
    /* Withdraw Modal */
    .withdraw-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1001;
        justify-content: center;
        align-items: center;
    }
    
    .withdraw-modal-content {
        background: white;
        border-radius: 15px;
        width: 90%;
        max-width: 500px;
        padding: 20px;
        position: relative;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }
    
    .withdraw-close-btn {
        position: absolute;
        top: 15px;
        right: 20px;
        font-size: 24px;
        cursor: pointer;
        color: #888;
        transition: color 0.2s ease;
    }
    
    .withdraw-close-btn:hover {
        color: #333;
    }
    
    .withdraw-modal h3 {
        margin-top: 0;
        color: #6e8efb;
    }
    
    .withdraw-options {
        margin: 20px 0;
    }
    
    .option-card {
        display: flex;
        align-items: center;
        padding: 15px;
        border: 1px solid #eee;
        border-radius: 10px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .option-card:hover {
        border-color: #6e8efb;
        background: #f8faff;
    }
    
    .option-icon {
        width: 40px;
        height: 40px;
        background: #f1f1f1;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        color: #6e8efb;
        font-size: 18px;
    }
    
    .option-info {
        flex: 1;
    }
    
    .option-info h4 {
        margin: 0 0 5px;
        color: #333;
    }
    
    .option-info p {
        margin: 0;
        font-size: 12px;
        color: #888;
    }
    
    .option-check {
        color: #6e8efb;
        opacity: 0;
        transition: opacity 0.2s ease;
    }
    
    .option-card.selected .option-check {
        opacity: 1;
    }
    
    .withdraw-form {
        display: none;
        margin-top: 20px;
    }
    
    .withdraw-form h4 {
        margin-top: 0;
        color: #555;
    }
    
    .form-group {
        margin-bottom: 15px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        color: #555;
    }
    
    .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
    }
    
    .submit-withdraw {
        width: 100%;
        padding: 12px;
        background: #6e8efb;
        color: white;
        border: none;
        border-radius: 4px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s ease;
        margin-top: 10px;
    }
    
    .submit-withdraw:hover {
        background: #5a7df4;
    }
    
    .minimum-notice {
        margin-top: 20px;
        padding: 10px;
        background: #fff8e1;
        border-radius: 4px;
        font-size: 13px;
        color: #ff8f00;
        display: flex;
        align-items: center;
    }
    
    .minimum-notice i {
        margin-right: 8px;
    }
    
    /* Animations */
    @keyframes slideUp {
        from {
            transform: translateY(20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    @keyframes slideDown {
        from {
            transform: translateY(-20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const notifications = @json($notifications);

        // Check if there are notifications
        if (notifications && notifications.length > 0) {
            // Notification bell functionality
            const notificationBell = document.getElementById('notification-bell');
            const notificationPopup = document.getElementById('notification-popup');
            const closeNotification = document.querySelector('.close-notification');
            
            notificationBell.addEventListener('click', function() {
                displayNotificationPopup(notifications);
                notificationPopup.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            });
            
            closeNotification.addEventListener('click', function() {
                notificationPopup.style.display = 'none';
                document.body.style.overflow = 'auto';
            });
            
            window.addEventListener('click', function(event) {
                if (event.target === notificationPopup) {
                    notificationPopup.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
            });
        }

        function displayNotificationPopup(notifications) {
            const notificationList = document.getElementById('notification-list');

            // Clear any existing notifications
            notificationList.innerHTML = "";

            // Add notifications to the list
            notifications.forEach(notification => {
                const listItem = document.createElement("li");
                listItem.className = "notification-item";
                listItem.setAttribute('data-notification-id', notification.id);

                // Notification message
                const message = document.createElement("div");
                message.className = "notification-message";
                message.textContent = notification.message;
                listItem.appendChild(message);

                // Buttons container
                const buttonsContainer = document.createElement("div");
                buttonsContainer.className = "notification-actions";
                
                // Mark as Read button
                const markAsReadBtn = document.createElement("button");
                markAsReadBtn.className = "btn-mark-read";
                markAsReadBtn.innerHTML = '<i class="fas fa-check"></i> Mark Read';
                markAsReadBtn.addEventListener('click', function() {
                    // AJAX call to mark as read
                    fetch(`/notifications/${notification.id}/mark-as-read`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            listItem.remove();
                            // Update badge count
                            const badge = document.querySelector('.notification-badge');
                            if(badge) {
                                const currentCount = parseInt(badge.textContent);
                                if(currentCount > 1) {
                                    badge.textContent = currentCount - 1;
                                } else {
                                    badge.remove();
                                }
                            }
                        }
                    });
                });
                
                buttonsContainer.appendChild(markAsReadBtn);
                
                // Append buttons to the list item
                listItem.appendChild(buttonsContainer);

                // Append the list item to the notification list
                notificationList.appendChild(listItem);
            });
        }

        // Rules Panel Toggle
        function showRules() {
            const rulesPanel = document.getElementById('rules-panel');
            rulesPanel.style.display = 'block';
        }
        
        function hideRules() {
            const rulesPanel = document.getElementById('rules-panel');
            rulesPanel.style.display = 'none';
        }
        
        // Guide Modal Functionality
        const guideAnimator = document.getElementById('guide-animator');
        const guideModal = document.getElementById('guide-modal');
        const guideCloseBtn = document.querySelector('.guide-close-btn');
        const tabButtons = document.querySelectorAll('.guide-tab-btn');
        const tabPanes = document.querySelectorAll('.tab-pane');
        
        guideAnimator.addEventListener('click', function() {
            guideModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        });
        
        guideCloseBtn.addEventListener('click', function() {
            guideModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        });
        
        window.addEventListener('click', function(event) {
            if (event.target === guideModal) {
                guideModal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
        
        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                const tabId = this.getAttribute('data-tab');
                
                // Remove active class from all buttons and panes
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabPanes.forEach(pane => pane.classList.remove('active'));
                
                // Add active class to clicked button and corresponding pane
                this.classList.add('active');
                document.getElementById(`${tabId}-tab`).classList.add('active');
            });
        });
        
        // Withdraw Modal Functionality
        const withdrawBtn = document.querySelector('.btn-withdraw');
        const withdrawModal = document.getElementById('withdraw-modal');
        const withdrawCloseBtn = document.querySelector('.withdraw-close-btn');
        const optionCards = document.querySelectorAll('.option-card');
        const withdrawForms = document.querySelectorAll('.withdraw-form');
        
        function showWithdrawOptions() {
            withdrawModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        
        withdrawCloseBtn.addEventListener('click', function() {
            withdrawModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        });
        
        window.addEventListener('click', function(event) {
            if (event.target === withdrawModal) {
                withdrawModal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
        
        function selectWithdrawOption(option) {
            // Remove selected class from all cards
            optionCards.forEach(card => card.classList.remove('selected'));
            
            // Add selected class to clicked card
            event.currentTarget.classList.add('selected');
            
            // Hide all forms
            withdrawForms.forEach(form => form.style.display = 'none');
            
            // Show corresponding form
            document.getElementById(`${option}-form`).style.display = 'block';
        }
        
        // Copy Referral Link Function
        window.copyReferralLink = function() {
            const referralLink = document.getElementById('referral-link');
            referralLink.select();
            document.execCommand('copy');
            
            // Show copied feedback
            const originalText = event.target.innerHTML;
            event.target.innerHTML = '<i class="fas fa-check"></i> Copied!';
            event.target.style.background = '#4CAF50';
            
            setTimeout(() => {
                event.target.innerHTML = originalText;
                event.target.style.background = '#6e8efb';
            }, 2000);
        };
        
        // Mobile navigation active state
        const navItems = document.querySelectorAll('.nav-item');
        const currentPath = window.location.pathname;
        
        navItems.forEach(item => {
            const tab = item.getAttribute('data-tab');
            if ((tab === 'home' && currentPath === '/pm/dashboard') ||
                (tab === 'products' && currentPath.includes('/pm/products')) ||
                (tab === 'orders' && currentPath.includes('/pm/orders')) ||
                (tab === 'about' && currentPath === '/pm/about')) {
                item.classList.add('active');
            } else {
                item.classList.remove('active');
            }
        });
    });
</script>
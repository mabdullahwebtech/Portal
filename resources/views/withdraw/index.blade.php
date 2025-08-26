@extends('layouts.dashboard')

@section('content')
<div class="container">
    @if(session('success'))
        <div class="alert alert-success animate__animated animate__fadeInDown">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger animate__animated animate__fadeInDown">{{ session('error') }}</div>
    @endif

    <div class="balance-container">
        <div class="balance-card animate__animated animate__fadeInLeft">
            <div class="icon-container">
                <i class="fas fa-wallet balance-icon text-primary"></i>
            </div>
            <h3>Total Referral Balance</h3>
            <p class="amount text-primary">$ {{ number_format($totalCommission, 2) }}</p>
            <div class="text-center mt-4">
                <button class="btn-withdraw" onclick="openWithdrawModal()">
                    <i class="fas fa-money-bill-wave"></i> Withdraw Now
                </button>
            </div>
        </div>

        <div class="balance-card paid animate__animated animate__fadeInUp">
            <div class="icon-container">
                <i class="fas fa-hand-holding-usd balance-icon text-danger"></i>
            </div>
            <h3>Withdrawn Balance</h3>
            <p class="amount text-danger">$ {{ number_format($paidCommission, 2) }}</p>
        </div>
        
        
       
        <div class="balance-card remaining animate__animated animate__fadeInRight">
            <div class="icon-container">
                <i class="fas fa-piggy-bank balance-icon text-success"></i>
            </div>
            <h3>Withdrawable Balance</h3>
            <p class="amount text-success">$ {{ number_format($Commission, 2) }}</p>
            <div class="text-center mt-4">
                <button class="btn-withdraw" onclick="openWithdrawModal()">
                    <i class="fas fa-money-bill-wave"></i> Withdraw Now
                </button>
            </div>
        </div>
    </div>


  <div class="balance-card paid animate__animated animate__fadeInUp">
            <div class="icon-container">
                <i class="fas fa-hand-holding-usd balance-icon text-danger"></i>
            </div>
            <h3>Pending Balance</h3>
            <p>When your Referral Place a order then you can withdraw</p>
            <p class="amount text-danger">$ {{ number_format($pendingCommission, 2) }}</p>
        </div>

    <!-- Withdrawal Modal -->
    <div class="modal" id="withdrawModal">
        <div class="modal-content animate__animated animate__zoomIn">
            <span class="close" onclick="closeWithdrawModal()">&times;</span>
            <h4 class="modal-title">Enter Your withdraw Method</h4>
            <form action="{{ route('withdraw.store') }}" method="POST">
                @csrf
                <!--<div class="form-group">-->
                <!--    <label><i class="fas fa-university"></i> Your Name:</label>-->
                <!--    <input type="text" name="bank_name" class="form-control" required>-->
                <!--</div>-->

                <div class="form-group">
                    <label><i class="fas fa-university"></i> Enter PayPal:</label>
                    <input type="text" name="account_title" class="form-control" required>
                </div>

                <!--<div class="form-group">-->
                <!--    <label><i class="fas fa-credit-card"></i> IBAN:</label>-->
                <!--    <input type="text" name="iban" class="form-control" required>-->
                <!--</div>-->

                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Submit Request
                </button>
            </form>
        </div>
    </div>

    <!-- User Guide Tooltip -->
    <div class="user-guide">
        <button class="guide-btn animate__animated animate__bounceIn animate__delay-1s" onclick="toggleGuide()">
            <i class="fas fa-question-circle"></i>
        </button>
        <div class="guide-content" id="guideContent">
            <h5><i class="fas fa-lightbulb"></i> Quick Guide</h5>
            <ul>
                <li>Click "Withdraw Now" to request a withdrawal</li>
                <li>Enter accurate bank details</li>
                <li>Withdrawals are processed within 24-48 hours</li>
                <li>Check your email for confirmation</li>
            </ul>
        </div>
    </div>
</div>
@endsection

<script>
    function openWithdrawModal() {
        document.getElementById("withdrawModal").style.display = "flex";
        document.body.classList.add('modal-open');
    }

    function closeWithdrawModal() {
        document.getElementById("withdrawModal").style.display = "none";
        document.body.classList.remove('modal-open');
    }

    function toggleGuide() {
        const guide = document.getElementById("guideContent");
        guide.classList.toggle("show-guide");
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById("withdrawModal");
        if (event.target == modal) {
            closeWithdrawModal();
        }
    }
</script>

<style>
    /* Add animate.css for animations */
    @import url('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');
    
    :root {
        --primary: #4a6bff;
        --success: #28a745;
        --danger: #dc3545;
        --warning: #ffc107;
        --light-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        --transition: all 0.3s ease;
    }

    .container {
        max-width: 800px;
        margin: auto;
        padding: 30px 20px;
        position: relative;
    }

    /* Alerts */
    .alert {
        animation-duration: 0.5s;
        margin-bottom: 25px;
        border-radius: 8px;
        padding: 15px;
        font-weight: 500;
    }

    /* Balance Cards */
    .balance-container {
        display: flex;
        flex-direction: column;
        gap: 25px;
        align-items: center;
    }

    .balance-card {
        width: 100%;
        padding: 25px;
        border-radius: 16px;
        text-align: center;
        font-size: 18px;
        font-weight: bold;
        box-shadow: var(--light-shadow);
        position: relative;
        overflow: hidden;
        transition: var(--transition);
        background: white;
        border-top: 4px solid transparent;
        transform: translateY(0);
    }

    .balance-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .balance-card.paid {
        border-top-color: var(--danger);
        background: linear-gradient(to bottom, #fff9f9, #ffffff);
    }

    .balance-card.remaining {
        border-top-color: var(--success);
        background: linear-gradient(to bottom, #f9fff9, #ffffff);
    }

    .icon-container {
        width: 70px;
        height: 70px;
        margin: 0 auto 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(74, 107, 255, 0.1);
        border-radius: 50%;
        transition: var(--transition);
    }

    .balance-card:hover .icon-container {
        transform: scale(1.1) rotate(5deg);
    }

    .paid .icon-container {
        background: rgba(220, 53, 69, 0.1);
    }

    .remaining .icon-container {
        background: rgba(40, 167, 69, 0.1);
    }

    .balance-icon {
        font-size: 32px;
    }

    .amount {
        font-size: 32px;
        font-weight: bold;
        margin: 15px 0;
        transition: var(--transition);
    }

    .balance-card:hover .amount {
        color: var(--primary);
    }

    .paid:hover .amount {
        color: var(--danger);
    }

    .remaining:hover .amount {
        color: var(--success);
    }

    /* Buttons */
    .btn-withdraw {
        background: var(--primary);
        color: white;
        font-size: 18px;
        padding: 12px 30px;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        transition: var(--transition);
        box-shadow: 0 4px 15px rgba(74, 107, 255, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 10px;
        position: relative;
        overflow: hidden;
    }

    .btn-withdraw:hover {
        background: #3a5bef;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(74, 107, 255, 0.4);
    }

    .btn-withdraw:active {
        transform: translateY(0);
    }

    .btn-withdraw::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: rgba(255, 255, 255, 0.1);
        transform: rotate(45deg);
        transition: var(--transition);
    }

    .btn-withdraw:hover::after {
        left: 100%;
    }

    /* Modal */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }

    .modal-content {
        background: white;
        padding: 30px;
        border-radius: 16px;
        width: 90%;
        max-width: 450px;
        text-align: center;
        position: relative;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .modal-title {
        font-size: 24px;
        margin-bottom: 25px;
        color: var(--primary);
    }

    .close {
        position: absolute;
        top: 15px;
        right: 20px;
        font-size: 28px;
        cursor: pointer;
        color: #888;
        transition: var(--transition);
    }

    .close:hover {
        color: #333;
        transform: rotate(90deg);
    }

    .form-group {
        margin-bottom: 20px;
        text-align: left;
    }

    .form-group label {
        font-weight: bold;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #555;
        margin-bottom: 8px;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #eee;
        border-radius: 8px;
        transition: var(--transition);
        font-size: 16px;
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(74, 107, 255, 0.2);
        outline: none;
    }

    .btn-submit {
        background: var(--primary);
        color: white;
        font-size: 18px;
        padding: 14px 30px;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        transition: var(--transition);
        box-shadow: 0 4px 15px rgba(74, 107, 255, 0.3);
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 10px;
    }

    .btn-submit:hover {
        background: #3a5bef;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(74, 107, 255, 0.4);
    }

    /* User Guide */
    .user-guide {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 999;
    }

    .guide-btn {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: var(--primary);
        color: white;
        border: none;
        font-size: 24px;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .guide-btn:hover {
        transform: scale(1.1) rotate(15deg);
        background: #3a5bef;
    }

    .guide-content {
        position: absolute;
        bottom: 70px;
        right: 0;
        width: 250px;
        background: white;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        opacity: 0;
        visibility: hidden;
        transition: var(--transition);
        transform: translateY(10px);
    }

    .guide-content.show-guide {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .guide-content h5 {
        color: var(--primary);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .guide-content ul {
        padding-left: 20px;
        text-align: left;
        margin-bottom: 0;
    }

    .guide-content li {
        margin-bottom: 8px;
        font-size: 14px;
    }

    /* Responsive adjustments */
    @media (min-width: 768px) {
        .balance-container {
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .balance-card {
            width: calc(50% - 15px);
        }
    }

    @media (min-width: 992px) {
        .balance-card {
            width: calc(33.333% - 20px);
        }
    }

    /* Animation delays for cards */
    .balance-card:nth-child(1) {
        animation-delay: 0.1s;
    }
    .balance-card:nth-child(2) {
        animation-delay: 0.2s;
    }
    .balance-card:nth-child(3) {
        animation-delay: 0.3s;
    }
</style>
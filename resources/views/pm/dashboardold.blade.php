@extends('layouts.dashboard')

@section('content')

<!-- Notification Popup -->
<div id="notification-popup" class="notification-popup">
    <div class="notification-content">
        <h4>Notifications. Read to disapear</h4>
        <ul id="notification-list"></ul>
    </div>
</div>

<div class="dashboard-container">
    <div class="container-fluid mt-4">
        <div class="row g-4">

            <!-- Available Products -->
            <div class="col-md-4 col-sm-6 col-12">
                <a href="{{ route('pm.products') }}">
                    <div class="stat-card" style="border-left: 5px solid #007bff;">
                        <div class="stat-icon" style="color: #007bff;">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <h5>Available Products</h5>
                        <div class="stat-value">{{ $availableProducts }}</div>
                    </div>
                </a>
            </div>
              <!-- Refunded Orders -->
            <div class="col-md-4 col-sm-6 col-12">
                <a href="{{ route('pm.refunded', ['status' => 'refunded']) }}">
                    <div class="stat-card" style="border-left: 5px solid #dc3545;">
                        <div class="stat-icon" style="color: #dc3545;">
                            <i class="fas fa-undo-alt"></i>
                        </div>
                        <h5>Refunded Orders</h5>
                        <div class="stat-value">{{ $refundedOrders }}</div>
                    </div>
                </a>
            </div>
            
               <div class="col-md-4 col-sm-6 col-12">
                <a href="{{ route('pm.products') }}">
                    <div class="stat-card" style="border-left: 5px solid #007bff;">
                       
                          <div class="stat-value">Rules</div>
                       <div class="order-info">
    <p><span class="icon">🛒</span> Place Order and Submit on Your Favourite Product.</p>
    <p><span class="icon">💸</span> To Get <span>Refund</span>, Upload a <span>Review</span> Image.</p>
    <p><span class="icon">⏳</span> Wait for <span>3 to 4 working days</span> for processing.</p>
    <p><span class="icon">📩</span> For More Information, DM to Customer Care.</p>
</div>

                      
                    </div>
                </a>
            </div>

            <!-- Total Orders -->
            <div class="col-md-4 col-sm-6 col-12">
                <a href="{{ route('pm.orders') }}">
                    <div class="stat-card" style="border-left: 5px solid #28a745;">
                        <div class="stat-icon" style="color: #28a745;">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h5>Total Orders</h5>
                        <div class="stat-value">{{ $totalOrders }}</div>
                    </div>
                </a>
            </div>

          

            <!-- Ordered Orders -->
            <div class="col-md-4 col-sm-6 col-12">
                <a href="{{ route('pm.ordered') }}">
                    <div class="stat-card" style="border-left: 5px solid #ffc107;">
                        <div class="stat-icon" style="color: #ffc107;">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <h5>Ordered Orders</h5>
                        <div class="stat-value">{{ $orderedOrders }}</div>
                    </div>
                </a>
            </div>

            <!-- Reviewed Orders -->
            <div class="col-md-4 col-sm-6 col-12">
                <a href="{{ route('pm.reviewed', ['status' => 'reviewed']) }}">
                    <div class="stat-card" style="border-left: 5px solid #17a2b8;">
                        <div class="stat-icon" style="color: #17a2b8;">
                            <i class="fas fa-star"></i>
                        </div>
                        <h5>Reviewed Orders</h5>
                        <div class="stat-value">{{ $reviewedOrders }}</div>
                    </div>
                </a>
            </div>

            <!-- Delivered Orders -->
            <div class="col-md-4 col-sm-6 col-12">
                <a href="{{ route('pm.orders', ['status' => 'delivered']) }}">
                    <div class="stat-card" style="border-left: 5px solid #6610f2;">
                        <div class="stat-icon" style="color: #6610f2;">
                            <i class="fas fa-truck"></i>
                        </div>
                        <h5>Delivered Orders</h5>
                        <div class="stat-value">{{ $deliverdOrders }}</div>
                    </div>
                </a>
            </div>

            <!-- Wrong Orders -->
            <div class="col-md-4 col-sm-6 col-12">
                <a href="{{ route('pm.refunded', ['status' => 'refunded']) }}">
                    <div class="stat-card" style="border-left: 5px solid #6c757d;">
                        <div class="stat-icon" style="color: #6c757d;">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <h5>Wrong Orders</h5>
                        <div class="stat-value">{{ $canceledOrders }}</div>
                    </div>
                </a>
            </div>

            <!-- On Hold Orders -->
            <div class="col-md-4 col-sm-6 col-12">
                <a href="{{ route('pm.refunded', ['status' => 'refunded']) }}">
                    <div class="stat-card" style="border-left: 5px solid #fd7e14;">
                        <div class="stat-icon" style="color: #fd7e14;">
                            <i class="fas fa-pause-circle"></i>
                        </div>
                        <h5>On Hold</h5>
                        <div class="stat-value">{{ $onholdOrders }}</div>
                    </div>
                </a>
            </div>

        </div>
    </div>
</div>
@endsection

<style>
    .dashboard-container {
        margin-top: -50px;
        background-color: #f8f9fa;
        min-height: 100vh;
        padding-bottom: 50px;
    }
    
    
    
    
    .order-info {
        text-align:left ;
            font-family: Arial, sans-serif;
            /*background: #f8f9fa;*/
            /*padding: 15px;*/
            /*border-radius: 10px;*/
            /*box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);*/
            /*max-width: 400px;*/
            /*margin: auto;*/
        }
    
     /*.order-info {*/
     /*       font-family: Arial, sans-serif;*/
     /*       background: #f8f9fa;*/
     /*       padding: 15px;*/
     /*       border-radius: 10px;*/
     /*       box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);*/
     /*       max-width: 400px;*/
     /*       margin: auto;*/
     /*   }*/
     /*   .order-info p {*/
     /*       font-size: 16px;*/
     /*       margin: 10px 0;*/
     /*       display: flex;*/
     /*       align-items: center;*/
     /*   }*/
     /*   .order-info span {*/
     /*       color: #ff5722;*/
     /*       font-weight: bold;*/
     /*   }*/
     /*   .icon {*/
     /*       margin-right: 10px;*/
     /*       color: #007bff;*/
     /*   }*/

    .stat-card {
        /*margin-top: 30px;*/
        background: #ffffff;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin: 10px 0;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    }

    .stat-icon {
        font-size: 2.5rem;
        margin-bottom: 15px;
    }

    .stat-card h5 {
        font-size: 1.2rem;
        color: #333;
        margin-bottom: 10px;
    }

    .stat-value {
        font-size: 1.8rem;
        font-weight: bold;
        color: #333;
    }

    .notification-popup {
        position: fixed;
        top: 20%;
        left: 50%;
        transform: translateX(-50%);
        width: 400px;
        background-color: #ffffff;
        border-radius: 15px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        padding: 25px;
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease, visibility 0.3s ease, transform 0.3s ease;
    }

    .notification-popup.show {
        opacity: 1;
        visibility: visible;
        transform: translate(-50%, -10px);
    }

    .notification-popup h4 {
        margin-bottom: 20px;
        font-size: 20px;
        color: #333;
    }

    .notification-popup ul {
        list-style-type: none;
        padding: 0;
        margin: 0;
    }

    .notification-popup ul li {
        padding: 15px 0;
        border-bottom: 1px solid #eee;
        font-size: 14px;
        color: #555;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .notification-popup ul li:last-child {
        border-bottom: none;
    }

    @media (max-width: 768px) {
        
        .stat-card {
            margin-top: 30px;
            margin-left: 8%;
            margin-right: 8%;
            margin-bottom: -25px;
        }

        .notification-popup {
            width: 90%;
            padding: 15px;
        }
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const notifications = @json($notifications);

        // Check if there are notifications
        if (notifications && notifications.length > 0) {
            displayNotificationPopup(notifications);
        }

        function displayNotificationPopup(notifications) {
            const popup = document.getElementById("notification-popup");
            const notificationList = document.getElementById("notification-list");

            // Clear any existing notifications
            notificationList.innerHTML = "";

            // Add notifications to the list
            notifications.forEach(notification => {
                const listItem = document.createElement("li");
                listItem.className = "notification-item";
                listItem.setAttribute('data-notification-id', notification.id);

                // Notification message
                const message = document.createElement("span");
                message.textContent = notification.message;
                listItem.appendChild(message);

                // Buttons container
                const buttonsContainer = document.createElement("div");
                buttonsContainer.className = "notification-buttons";

                // Reply button
                const replyButton = document.createElement("a");
                replyButton.href = "{{ route('send-to-manager-form') }}";
                replyButton.className = "btn btn-reply";
                replyButton.innerHTML = '<i class="fas fa-reply"></i> Reply';
                buttonsContainer.appendChild(replyButton);

                // Mark as Read button (using form submission)
                const markAsReadForm = document.createElement("form");
                markAsReadForm.action = `{{ route('notifications.pomarkAsRead', '') }}/${notification.id}`;
                markAsReadForm.method = "POST";
                markAsReadForm.innerHTML = `
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-mark-as-read">
                        <i class="fas fa-check-circle"></i> Read
                    </button>
                `;
                buttonsContainer.appendChild(markAsReadForm);

                // Append buttons to the list item
                listItem.appendChild(buttonsContainer);

                // Append the list item to the notification list
                notificationList.appendChild(listItem);
            });

            // Show the popup with a smooth transition
            popup.classList.add('show');
        }

        function closeNotificationPopup() {
            const popup = document.getElementById("notification-popup");
            popup.classList.remove('show');
        }
    });
</script>
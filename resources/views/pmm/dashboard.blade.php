@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <style>
        /* Dashboard container styling */
        .dashboard-container {
            margin-top: -50px;
            min-height: 100vh;
            padding-bottom: 50px;
        }

        /* Stat card container */
        .stat-card {
            margin-top: 70px; /* Margin from the top */
            background: #ffffff;
              margin-bottom: -60px;
            border-left: 5px solid #007bff; /* Colored line on the left */
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center; /* Center align text */
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
        }

        /* Stat title styling */
        .stat-title {
            /*margin-top: 10px ;*/
            font-size: 1.1rem;
            color: #333;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center; /* Center align title and icon */
        }

        .stat-title i {
            font-size: 1.5rem;
            margin-right: 10px;
            color: #007bff; /* Icon color */
        }

        /* Stat value styling */
        .stat-value {
            font-size: 1.8rem;
            font-weight: bold;
            color: #333;
            text-align: center; /* Center align value */
        }

        /* Custom colored lines for each stat card */
        .stat-card.total-users {
            border-left-color: #007bff; /* Blue */
        }

        .stat-card.total-products {
            border-left-color: #28a745; /* Green */
        }

        .stat-card.total-orders {
            border-left-color: #dc3545; /* Red */
        }

        .stat-card.refunded-orders {
            border-left-color: #ffc107; /* Yellow */
        }

        .stat-card.ordered-orders {
            border-left-color: #17a2b8; /* Cyan */
        }

        .stat-card.reviewed-orders {
            border-left-color: #6610f2; /* Purple */
        }

        .stat-card.delivered-orders {
            border-left-color: #008000; /* Dark Green */
        }

        /* Responsive design for mobile */
        @media (max-width: 768px) {
            .stat-card {
                margin-left: 10%; /* Left margin for mobile */
                margin-right: 10%; /* Right margin for mobile */
                margin-top: 80px;
                margin-bottom: -70px;
                /* Margin from the top for mobile */
            }

            .stat-title {
                font-size: 1rem;
            }

            .stat-value {
                font-size: 1.5rem;
            }
            .h3{
                 margin-top: 80px;
            }
            
        }
    </style>

    <div class="dashboard-container">
        <!-- Statistics Section -->
        <div class="row">
            <!-- Total Users -->
            <div class="col-md-3 mb-3">
                <div class="stat-card total-users">
                    <h5 class="stat-title">
                        <i class="fas fa-users"></i> Total Users
                    </h5>
                    <p class="stat-value">{{ $totalPMs }}</p>
                </div>
            </div>

            <!-- Total Products -->
            <div class="col-md-3 mb-3">
                <div class="stat-card total-products">
                    <h5 class="stat-title">
                        <i class="fas fa-box"></i> Total Products
                    </h5>
                    <p class="stat-value">{{ $totalProducts }}</p>
                </div>
            </div>

            <!-- Total Orders -->
            <div class="col-md-3 mb-3">
                <div class="stat-card total-orders">
                    <h5 class="stat-title">
                        <i class="fas fa-shopping-cart"></i> Total Orders
                    </h5>
                    <p class="stat-value">{{ $totalOrders }}</p>
                </div>
            </div>

            <!-- Refunded Orders -->
            <div class="col-md-3 mb-3">
                <div class="stat-card refunded-orders">
                    <h5 class="stat-title">
                        <i class="fas fa-undo"></i> Refunded Orders
                    </h5>
                    <p class="stat-value">{{ $refundedOrders }}</p>
                </div>
            </div>

            <!-- Ordered Orders -->
            <div class="col-md-3 mb-3">
                <div class="stat-card ordered-orders">
                    <h5 class="stat-title">
                        <i class="fas fa-clipboard-list"></i> Ordered Orders
                    </h5>
                    <p class="stat-value">{{ $orderedOrders }}</p>
                </div>
            </div>

            <!-- Reviewed Orders -->
            <div class="col-md-3 mb-3">
                <div class="stat-card reviewed-orders">
                    <h5 class="stat-title">
                        <i class="fas fa-star"></i> Reviewed Orders
                    </h5>
                    <p class="stat-value">{{ $reviewedOrders }}</p>
                </div>
            </div>

            <!-- Delivered Orders -->
            <div class="col-md-3 mb-3">
                <div class="stat-card delivered-orders">
                    <h5 class="stat-title">
                        <i class="fas fa-truck"></i> Delivered Orders
                    </h5>
                    <p class="stat-value">{{ $deliveredOrders }}</p>
                </div>
            </div>
          <h3></h3>
        </div>
    </div>
@endsection

@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="container py-5">
   
       
         
        <div class="row">
             
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card">
                    <div class="card-header dashboard-card-header">All Orders</div>
                    <div class="card-body">
                        <h3>{{ $allOrders }}</h3>
                    </div>
                </div>
            </div>

             
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card">
                    <div class="card-header dashboard-card-header">Ordered Orders</div>
                    <div class="card-body">
                        <h3>{{ $orderedOrders }}</h3>
                    </div>
                </div>
            </div>

             
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card">
                    <div class="card-header dashboard-card-header">Refunded Orders</div>
                    <div class="card-body">
                        <h3>{{ $refundedOrders }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
             
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card">
                    <div class="card-header dashboard-card-header">Canceled Orders</div>
                    <div class="card-body">
                        <h3>{{ $canceledOrders }}</h3>
                    </div>
                </div>
            </div>

            
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card">
                    <div class="card-header dashboard-card-header">Reviewed Orders</div>
                    <div class="card-body">
                        <h3>{{ $reviewedOrders }}</h3>
                    </div>
                </div>
            </div>

            
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card">
                    <div class="card-header dashboard-card-header">Total Users</div>
                    <div class="card-body">
                        <h3>{{ $totalUsers }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
             PMM Users 
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card">
                    <div class="card-header dashboard-card-header">PMM Users</div>
                    <div class="card-body">
                        <h3>{{ $pmmUsers }}</h3>
                    </div>
                </div>
            </div>

             
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card">
                    <div class="card-header dashboard-card-header">PM Users</div>
                    <div class="card-body">
                        <h3>{{ $pmUsers }}</h3>
                    </div>
                </div>
            </div>

             
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card">
                    <div class="card-header dashboard-card-header">User Users</div>
                    <div class="card-body">
                        <h3>{{ $userUsers }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
             
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card">
                    <div class="card-header dashboard-card-header">Admin Users</div>
                    <div class="card-body">
                        <h3>{{ $adminUsers }}</h3>
                    </div>
                </div>
            </div>

             
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card">
                    <div class="card-header dashboard-card-header">All Products</div>
                    <div class="card-body">
                        <h3>{{ $allProducts }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .dashboard-card {
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease-in-out;
        }

        .dashboard-card:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        .dashboard-card-header {
            background-color: #007bff;
            color: white;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            padding: 10px;
            border-radius: 8px 8px 0 0;
        }

        .container {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 8px;
        }

        h3 {
            font-size: 2.5rem;
            font-weight: bold;
            color: #333;
            text-align: center;
        }

        ul {
            margin: 20px 0;
        }

        ul li a {
            color: #007bff;
            font-size: 1.2rem;
        }

        ul li a:hover {
            text-decoration: underline;
        }

        .row {
            margin-top: 20px;
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Optional JavaScript to add interactivity
        document.addEventListener("DOMContentLoaded", function() {
            let cards = document.querySelectorAll('.dashboard-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    card.style.transition = 'transform 0.3s ease';
                    card.style.transform = 'scale(1.05)';
                });
                card.addEventListener('mouseleave', function() {
                    card.style.transition = 'transform 0.3s ease';
                    card.style.transform = 'scale(1)';
                });
            });
        });
    </script>
@endpush

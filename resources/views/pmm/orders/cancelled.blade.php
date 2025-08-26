@extends('layouts.app')

@section('content')
    <!-- Orders Page Content -->
    <div class="container-fluid px-0"> <!-- Remove left and right padding -->
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-body p-4">
                <h2 class="text-dark fw-semibold mb-3">Orders</h2>

                <!-- Search Bar Section with Icon -->
                {{-- <div class="mb-4">
                    <form action="{{ route('orders.search') }}" method="GET" class="d-flex">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search Orders" aria-label="Search Orders">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> <!-- Font Awesome search icon -->
                            </button>
                        </div> --}}
                    {{-- </form>
                </div> --}}

                <!-- Orders Table -->
                <form action="{{ route('pmm.orders.index') }}" method="GET" class="d-flex align-items-center">
                    <input type="text" name="search_order_number" class="form-control form-control-sm me-2" placeholder="Search Order Number" value="{{ request()->search_order_number }}">
                    <input type="email" name="search_email" class="form-control form-control-sm me-2" placeholder="Search PayPal Email" value="{{ request()->search_email }}">
                    <button type="submit" class="btn btn-primary btn-sm">Search</button>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Image</th>
                                <th>Email</th>
                                <th>Buyer</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td class="fw-bold">{{ $order->order_number }}</td>
                                    <td>
                                        @if($order->product->image)
                                            <img src="{{ asset('storage/' . $order->product->image) }}" class="img-thumbnail">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>
                                    <td>{{ $order->email }}</td>
                                       <td>
    <a href="{{ route('user.profile', $order->pm->id) }}" class="text-primary">
        {{ $order->pm->name }}
    </a>
</td>
                                    <td>
                                        <span class="badge
                                            {{ $order->status == 'Pending' ? 'badge-warning' :
                                                ($order->status == 'Reviewed' ? 'badge-info' :
                                                ($order->status == 'Delivered' ? 'badge-success' : 'badge-danger')) }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <!-- View and Edit buttons with icons -->
                                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-info btn-sm">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                        <form action="{{ route('orders.edit', $order->id) }}" method="GET" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-primary btn-sm">
                                                <i class="bi bi-pencil"></i> Edit
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Enlarged Image -->
    <div id="imageModal" class="modal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="Enlarged Image" class="img-fluid" />
                </div>
            </div>
        </div>
    </div>

    <!-- Inline CSS for Table Responsiveness, Layout, and Consistent Image Size -->
    <style>
        /* Remove left and right margins and padding */
        .container-fluid {
            padding-left: 0;
            padding-right: 0;
        }

        /* Ensure the table is responsive */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Styling the table itself */
        .table {
            width: 100%;
            margin-bottom: 0; /* Remove default margin */
            background-color: #f9f9f9; /* Light background color for rows */
        }

        /* Adjust table cells for better readability */
        .table th, .table td {
            padding: 12px; /* Consistent padding */
            vertical-align: middle; /* Align content in the middle */
        }

        /* Prevent content from overflowing */
        .table td {
            text-overflow: ellipsis; /* Truncate content with ellipsis */
            white-space: nowrap; /* Prevent wrapping */
            overflow: hidden;
        }

        /* Fix the image size to a small fixed size */
        .table td img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            cursor: pointer;
        }

        /* Ensure consistent height for rows */
        .table tr {
            height: 60px; /* Adjust row height */
        }

        /* Modal styling */
        .modal {
            display: none;
            position: fixed;
            z-index: 1050;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
        }

        .modal-dialog {
            max-width: 90%;
            max-height: 90%;
            margin: 5% auto;
        }

        .modal-header .close {
            color: #fff;
            font-size: 1.5rem;
        }

        .modal-body {
            padding: 0;
        }

        .modal-body img {
            max-width: 100%;
            max-height: 80vh;
            object-fit: contain;
        }

        /* Custom badge styling */
        .badge {
            font-size: 0.875rem;
            padding: 0.5rem 0.75rem;
        }

        /* Custom button styling */
        .btn-outline-primary {
            border-color: #0d6efd;
            color: #0d6efd;
        }

        .btn-outline-primary:hover {
            background-color: #0d6efd;
            color: #fff;
        }
    </style>

    <!-- JavaScript for Image Modal -->
    <script>
        // Select all product images
        const images = document.querySelectorAll('.product-image');

        // Get the modal and modal image element
        const modal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');

        // Add click event listener for each image
        images.forEach(image => {
            image.addEventListener('click', (e) => {
                // Set the source of the modal image to the clicked image source
                modalImage.src = e.target.src;
                // Show the modal
                modal.style.display = 'block';
            });
        });

        // Close the modal when the close button is clicked
        document.querySelector('.close').addEventListener('click', () => {
            modal.style.display = 'none';
        });

        // Close the modal if the user clicks outside the modal content
        window.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
    </script>
@endsection

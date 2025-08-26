@extends('layouts.dashboard')

@section('content')
<div class="container-fluid px-0 mt-3">
    <!-- Remove left and right padding -->
        <!-- Search Filter -->
        <div class="row mb-4 mx-3"> <!-- Add horizontal margin for search inputs -->
            <div class="col-md-6">
                <input type="text" id="keywordSearch" class="form-control" placeholder="Search by Keyword">
            </div>
            {{-- <div class="col-md-6">
                <input type="text" id="soldBySearch" class="form-control" placeholder="Search by Sold By">
            </div> --}}
        </div>

        <!-- Table Container -->
        <div class="table-responsive">
        <div class="table-container mx-3"> <!-- Add horizontal margin for table -->
            <table id="productTable" class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Keyword</th>
                        <th>Sold By</th>
                        <th>Limit</th>
                        <th>Market</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-image" onclick="openModal(this)">
                            </td>
                            <td>
                                <div class="keyword-text">
                                    {{ Str::words($product->keyword, 15, '...') }} <!-- Truncate after 15 words -->
                                </div>
                            </td>
                            <td>{{ $product->sold_by }}</td>
                            <td>{{ $product->quantity }}</td>
                            <td>{{ $product->market ?? 'N/A' }}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="#" class="btn btn-danger btn-sm">STOP</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
         </div>
    </div>

    <!-- Modal for Enlarged Image -->
    <div id="imageModal" class="modal fade" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Enlarged Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img id="modalImage" src="" alt="Enlarged Image" class="img-fluid" />
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script for Search and Modal -->
    <script>
        // Function to open image in modal
        function openModal(imgElement) {
            const modalImage = document.getElementById('modalImage');
            modalImage.src = imgElement.src; // Set the source of the modal image to the clicked image
            const modal = new bootstrap.Modal(document.getElementById('imageModal'));
            modal.show(); // Show the modal
        }

        // Search Filter Functionality
        document.getElementById('keywordSearch').addEventListener('input', filterTable);
        document.getElementById('soldBySearch').addEventListener('input', filterTable);

        function filterTable() {
            const keyword = document.getElementById('keywordSearch').value.toLowerCase();
            const soldBy = document.getElementById('soldBySearch').value.toLowerCase();
            const rows = document.querySelectorAll('#productTable tbody tr');

            rows.forEach(row => {
                const keywordCell = row.cells[1].textContent.toLowerCase();
                const soldByCell = row.cells[2].textContent.toLowerCase();

                if (keywordCell.includes(keyword) && soldByCell.includes(soldBy)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>

    <style>
        /* Remove left and right margins and padding */
        .container-fluid {
            padding-left: 0;
            padding-right: 0;
            /* margin-top: 20px; */
        }

        /* Ensure fixed image size */
        .product-image {
            width: 60px; /* Fixed width for images */
            height: 60px; /* Fixed height for images */
            object-fit: cover; /* Ensures image fits without stretching */
            border-radius: 5px; /* Rounded corners for images */
            cursor: pointer; /* Indicates the image is clickable */
        }

        /* Table Styling */
        #productTable {
            font-size: 14px; /* Font size for the table */
            border-collapse: collapse;
            width: 100%;
            /* margin-top: 20px; */
        }

        /* Table Header Styling */
        #productTable th {
            background-color: #f8f9fa;
            color: #343a40;
            text-align: center;
            padding: 12px 10px;
            font-weight: bold;
        }

        /* Table Body Styling */
        #productTable td {
            background-color: #ffffff;
            text-align: center;
            padding: 12px 10px;
            vertical-align: middle; /* Align content vertically */
            height: 80px; /* Fixed height for table cells */
        }

        /* Truncate long keywords */
        .keyword-text {
            display: -webkit-box;
            -webkit-line-clamp: 2; /* Show only 2 lines */
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            /* margin-top: 20px; */

            line-height: 1.5; /* Adjust line height for better readability */
        }

        /* Action button styling */
        .action-buttons .btn {
            font-size: 12px;
            padding: 6px 12px;
        }

        /* Make table responsive */
        @media (max-width: 767px) {
            #productTable th, #productTable td {
                font-size: 12px;
                padding: 8px 4px;
            }

            .product-image {
                width: 40px;
                height: 40px;
            }

            .keyword-text {
                -webkit-line-clamp: 1; /* Show only 1 line on mobile */
            }
        }
    </style>
@endsection

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Order</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            max-width: 500px;
        }
        
        .form-title {
            color: #0d6efd;
            font-size: 1.4rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
        }
        
        .file-upload-card {
            border: 2px dashed #ddd;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            transition: all 0.3s;
            position: relative;
        }
        
        .file-upload-card:hover {
            border-color: #764ba2;
        }
        
        .file-upload-card.done {
            border-color: #28a745;
            background-color: #f8fff9;
        }
        
        .upload-btn {
            width: 100%;
            padding: 10px;
            font-weight: 500;
        }
        
        .file-input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            cursor: pointer;
        }
        
        .file-info {
            margin-top: 10px;
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        .done-tick {
            color: #28a745;
            font-size: 1.2rem;
            display: none;
            position: absolute;
            top: 10px;
            right: 10px;
        }
        
        .example-btn {
            cursor: pointer;
            color: #0d6efd;
            text-decoration: underline;
            font-size: 0.9rem;
        }
        
        .example-modal img {
            max-width: 100%;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        
        .user-guide {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            border-left: 4px solid #0d6efd;
        }
        
        .user-guide h5 {
            color: #0d6efd;
            margin-bottom: 10px;
        }
        
        .user-guide ul {
            padding-left: 20px;
            margin-bottom: 0;
        }
        
        .user-guide li {
            margin-bottom: 5px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container my-4 p-4">
        <h2 class="form-title text-center">Submit Order Details</h2>
        
        @if($errors->any())
            <div class="alert alert-danger">
                There is an input error, please correct the form below.
            </div>
        @endif
        
        <!-- User Guide Section -->
       
        
        <form action="{{ route('order.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            
            <!-- Order Number Field -->
            <div class="mb-3">
                <label for="order_number" class="form-label">Order Number <small class="text-muted">(e.g., 112-5005482-4225817)</small></label>
                <input type="text" class="form-control" id="order_number" name="order_number" value="{{ old('order_number') }}" required>
                @error('order_number')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- PayPal Email Field -->
            <div class="mb-3">
                <label for="email" class="form-label">PayPal Email <small class="text-muted">(e.g., example@gmail.com)</small></label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Order Screenshot Upload -->
            <div class="mb-3">
                <label class="form-label">Order Screenshot 
                        <span class="example-btn" data-bs-toggle="modal" data-bs-target="#exampleModal" data-img="order">View Example</span>
                    </label>
                <div class="file-upload-card" id="orderUploadCard">
                    <input type="file" name="order_image" id="orderImageInput" class="file-input" accept="image/*" required>
                    <button type="button" class="btn btn-outline-primary upload-btn">
                        <i class="fas fa-cloud-upload-alt me-2"></i>Select Order Screenshot
                    </button>
                    <div class="file-info" id="orderFileInfo">No file selected</div>
                    <i class="fas fa-check-circle done-tick" id="orderDoneTick"></i>
                  
                </div>
                
                 
                @error('order_image')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Summary Screenshot Upload -->
            <div class="mb-4">
                <label class="form-label">Summary Screenshot    <span class="example-btn" data-bs-toggle="modal" data-bs-target="#exampleModal" data-img="summary">View Example</span></label>
                <div class="file-upload-card" id="summaryUploadCard">
                    <input type="file" name="summary_image" id="summaryImageInput" class="file-input" accept="image/*" required>
                    <button type="button" class="btn btn-outline-primary upload-btn">
                        <i class="fas fa-cloud-upload-alt me-2"></i>Select Summary Screenshot
                    </button>
                    <div class="file-info" id="summaryFileInfo">No file selected</div>
                    <i class="fas fa-check-circle done-tick" id="summaryDoneTick"></i>
                
                     
              
                </div>
                @error('summary_image')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Submit Button -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-paper-plane me-2"></i>Submit Order
                </button>
            </div>
        </form>
    </div>
    
     <div class="user-guide">
            <h5><i class="fas fa-info-circle me-2"></i>How to Submit Your Order</h5>
            <ul>
                <li>Enter your exact Amazon order number</li>
                <li>Provide the PayPal email for refund</li>
                <li>Upload clear screenshots of your order and summary pages</li>
                <li>Review all information before submitting</li>
            </ul>
        </div>
    
    <!-- Example Images Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Example Screenshot</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="exampleImage" src="" alt="Example Screenshot" class="img-fluid">
                    <p class="mt-2 text-muted" id="exampleCaption"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Handle file uploads and show "Done" tick
        document.getElementById('orderImageInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const card = document.getElementById('orderUploadCard');
            const fileInfo = document.getElementById('orderFileInfo');
            const doneTick = document.getElementById('orderDoneTick');
            
            if (file) {
                fileInfo.textContent = file.name;
                card.classList.add('done');
                doneTick.style.display = 'block';
            } else {
                fileInfo.textContent = 'No file selected';
                card.classList.remove('done');
                doneTick.style.display = 'none';
            }
        });
        
        document.getElementById('summaryImageInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const card = document.getElementById('summaryUploadCard');
            const fileInfo = document.getElementById('summaryFileInfo');
            const doneTick = document.getElementById('summaryDoneTick');
            
            if (file) {
                fileInfo.textContent = file.name;
                card.classList.add('done');
                doneTick.style.display = 'block';
            } else {
                fileInfo.textContent = 'No file selected';
                card.classList.remove('done');
                doneTick.style.display = 'none';
            }
        });
        
        // Example image modal
        const exampleModal = document.getElementById('exampleModal');
        exampleModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const imageType = button.getAttribute('data-img');
            const modalTitle = exampleModal.querySelector('.modal-title');
            const modalImage = exampleModal.querySelector('#exampleImage');
            const modalCaption = exampleModal.querySelector('#exampleCaption');
            
            if (imageType === 'order') {
                modalTitle.textContent = 'Example Order Screenshot';
                modalImage.src = '{{ asset('storage/images/examples/order.jpg') }}'; // Replace with your actual image path
                modalCaption.textContent = 'This is how your order screenshot should look. Make sure all details are visible.';
            } else {
                modalTitle.textContent = 'Example Summary Screenshot';
                modalImage.src = '{{ asset('storage/images/examples/summary.jpg') }}'; // Replace with your actual image path
                modalCaption.textContent = 'This is how your summary screenshot should look. Include the full order summary.';
            }
        });
        
        // Click anywhere on the card to trigger file selection
        document.getElementById('orderUploadCard').addEventListener('click', function(e) {
            if (!e.target.classList.contains('file-input') && !e.target.classList.contains('example-btn')) {
                document.getElementById('orderImageInput').click();
            }
        });
        
        document.getElementById('summaryUploadCard').addEventListener('click', function(e) {
            if (!e.target.classList.contains('file-input') && !e.target.classList.contains('example-btn')) {
                document.getElementById('summaryImageInput').click();
            }
        });
    </script>
</body>
</html>
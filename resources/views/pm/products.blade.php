@extends('layouts.dashboard')

@section('content')
    <div class="filter-container">
        <input type="text" id="keywordFilter" onkeyup="filterProducts()" placeholder="Search by keyword..." class="search-input">
    </div>

    <div class="container-responsive" id="productContainer">
        @foreach ($products as $product)
            <div class="product-card" data-keyword="{{ strtolower($product->keyword) }}">
                <div class="card-content">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy" class="product-image" onclick="openModal(this)">
                    <div class="card-details">
                        <h6 class="keyword-text">{{ Str::words($product->keyword, 10, '...') }}</h6>
                        <p class="sold-by">Sold by: {{ $product->sold_by }}</p>

                        <div class="button-group">
                       <bottun class="success">    <a href="{{ route('pm.product.view', $product->id) }}" class="btn btn-view">View</a></bottun>
                       <a href="{{ $product->link }}" class="btn btn-order">
  Order <span class="arrow">→</span>
</a>

                          <bottun>   @if ($product->quantity > 0)
                                <a href="{{ route('order.create', $product->id) }}" class="btn btn-submit">Submit</a>
                            @else
                                <span class="btn btn-out-of-stock">Sold</span>
                            @endif</bottun>
                           
                          
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="modal">
        <div class="modal-content" onclick="event.stopPropagation()">
            <span class="close" onclick="closeModal()">&times;</span>
            <img id="modalImage" src="" alt="Enlarged Image" class="modal-image">
        </div>
    </div>
@endsection

<style>


/* Filter Search */
.filter-container {
    padding: 15px 10px;
    text-align: center;
}

.btn-success {
    background-color: #28a745;
    color: white;
}

.search-input {
    max-width: 600px;
    width: 100%;
    padding: 10px 15px;
    border-radius: 25px;
    border: 2px solid #ddd;
    font-size: 14px;
    background: #f8f9fa;
    transition: 0.3s;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

.search-input:focus {
    border-color: #999;
    background: #fff;
}

/* Product Container */
.container-responsive {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 12px;
    padding: 10px;
    max-width: 1200px;
    margin: auto;
}

/* Product Card */
.product-card {
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    height: 150px;
    transition: 0.3s;
}

.card-content {
    display: flex;
    height: 100%;
}

.product-image {
    /*width: 140px;*/
    height: 100%;
    object-fit: cover;
    cursor: pointer;
    background: #eee;
}

.card-details {
    flex: 1;
    padding: 8px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.keyword-text {
    font-size: 13px;
    font-weight: 600;
    margin: 0;
    color: #333;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.sold-by {
    font-size: 11px;
    color: #777;
    margin: 2px 0;
}

/* Button Group */
.button-group {
    display: flex;
    justify-content: space-between;
    gap: 1px;
    margin-top: 5px;
}

.btn {
    flex: 1;
    font-size: 10px;
    padding: 4px;
    border-radius: 4px;
    color: white;
    text-align: center;
    text-decoration: none;
    font-weight: 500;
    border: none;
    cursor: pointer;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.btn-view { background: #007bff; }
.btn-order { background: #ff6b6b; }
.btn-submit { background: #28a745; }
.btn-out-of-stock {
    background: #f0f0f0;
    color: #777;
    /*cursor: not-allowed;*/
}

/* Modal */
.modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100vw;
    height: 100vh;
    background-color: rgba(0,0,0,0.8);
    justify-content: center;
    align-items: center;
}

.modal-content {
    position: relative;
    max-width: 90%;
    max-height: 90%;
}

.modal-image {
    max-width: 100%;
    max-height: 80vh;
    border-radius: 8px;
}

.close {
    position: absolute;
    top: 30px;
    right: 0;
    color: black;
    font-size: 228px;
    font-weight: bold;
    cursor: pointer;
}

/* Mobile */
@media (max-width: 480px) {
    .container-responsive {
        grid-template-columns: 1fr;
        padding: 2px;
    }

    .product-card {
        height: 130px;
    }

    .product-image {
        width: 220px;
    }

    .card-details {
        padding: 6px;
    }

    .keyword-text {
        font-size: 12px;
    }

    .sold-by {
        font-size: 10px;
    }

    .button-group {
        gap: 3px;
    }

    .btn {
        font-size: 9px;
        padding: 3px;
    }
}
</style>

<script>
    function openModal(img) {
        document.getElementById('modalImage').src = img.src;
        document.getElementById('imageModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        document.getElementById('imageModal').style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    function filterProducts() {
        let input = document.getElementById('keywordFilter').value.toLowerCase();
        let cards = document.querySelectorAll('.product-card');
        cards.forEach(card => {
            let keyword = card.dataset.keyword;
            card.style.display = keyword.includes(input) ? 'flex' : 'none';
        });
    }

    // Close modal when clicking outside image
    window.addEventListener('click', function (e) {
        const modal = document.getElementById('imageModal');
        if (e.target === modal) closeModal();
    });
</script>

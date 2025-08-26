@extends('layouts.app')

@section('content')
    <div class="filter-container">
        <input type="text" id="keywordFilter" onkeyup="filterProducts()" placeholder="Search by keyword...">
    </div>

    <div class="Container-responsive" id="productContainer">
        @foreach ($products as $product)
            <div class="product-card" data-keyword="{{ strtolower($product->keyword) }}">
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-image" onclick="openModal(this)">
                <div class="card-body">
                    <h6 class="keyword-text">{{ Str::words($product->keyword, 10, '...') }}</h6>
                    <p class="sold-by">Sold by: {{ $product->sold_by }}</p>
                     <p class="sold-by">Type:  {{ $product->description }}</p>
                     
                     
                    <a href="{{ route('pmm.products.view', $product->id) }}" class="btn-success">
                        View Product <span class="arrow-icon"></span>
                    </a>
                   <form action="{{ route('products.toggleStatus', $product->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-{{ $product->status === 'active' ? 'danger' : 'success' }} btn-sm">
                                        <i class="fas {{ $product->status === 'active' ? 'fa-times-circle' : 'fa-check-circle' }}"></i>
                                        {{ $product->status === 'active' ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                </div>
                <!--<div class="create-buttons">-->
                                  
                                <!--</div>-->
            </div>
        @endforeach
    </div>

    <div id="imageModal" class="modal" onclick="closeModal()">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <img id="modalImage" src="" alt="Enlarged Image">
        </div>
    </div>
@endsection

<script>
    function openModal(imgElement) {
        document.getElementById('modalImage').src = imgElement.src;
        document.getElementById('imageModal').style.display = 'flex';
    }
    function closeModal() {
        document.getElementById('imageModal').style.display = 'none';
    }
    function filterProducts() {
        let input = document.getElementById('keywordFilter').value.toLowerCase();
        let productCards = document.querySelectorAll('.product-card');
        productCards.forEach(card => {
            let keyword = card.getAttribute('data-keyword');
            if (keyword.includes(input)) {
                card.style.display = "flex";
            } else {
                card.style.display = "none";
            }
        });
    }
</script>

<style>
.filter-container {
    width: 100%;
    margin-bottom: 16px;
    display: flex;
    justify-content: center;
}

#keywordFilter {
    margin-top: 8%;
    width: 100%;
    max-width: 400px;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 16px;
}

.Container-responsive {
    display: flex;
    flex-wrap: wrap;
    width: 100%;
    gap: 16px;
    justify-content: center;
}

.product-card {
    display: flex;
    width: 420px;
    flex-direction: row;
    align-items: center;
    border: none;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: transform 0.2s ease-in-out;
    text-align: left;
    background: #fff;
    border-radius: 8px;
    padding: 10px;
}

.product-card:hover {
    transform: translateY(-3px);
}

.product-image {
    width: 130px;
    height: 130px;
    object-fit: cover;
    cursor: pointer;
    border-radius: 6px;
}

.card-body {
    flex: 1;
}

.keyword-text {
    font-size: 16px;
    font-weight: bold;
    color: #333;
    line-height: 1.4;
}

.sold-by {
    font-size: 13px;
    color: #777;
}

.order-btn, .btn-success {
    margin-top: 5px;
    display: block;
    width: 100%;
    text-align: center;
    text-decoration: none;
    border-radius: 4px;
    font-weight: bold;
    font-size: 14px;
}

.order-btn {
     margin-top: 5px;
     /*margin-bottom: 5px;*/
    background-color: #ff5722;
    color: white;
}

.order-btn:hover {
    background-color: #e64a19;
}

.btn-success {
   
    background-color: blue;
    color: black;
}

@media (max-width: 750px) {
    .Container-responsive {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
    }
    .product-card {
        width: 100%;
        flex-direction: column;
        text-align: center;
        box-sizing: border-box;
    }
    .product-image {
        width: 100%;
        height: 180px;
    }
    .keyword-text {
        font-size: 14px;
    }
    .sold-by {
        font-size: 12px;
    }
}
</style>
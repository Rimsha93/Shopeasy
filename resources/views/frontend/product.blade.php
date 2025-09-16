@extends('layouts.frontend')

@section('title', $product->name . ' - ShopEasy')

@section('content')
    <!-- Product Detail Section -->
    <section class="container py-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('frontend.' . $product->category->type) }}">{{ ucfirst($product->category->type) }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="row">
            <!-- Product Image -->
            <div class="col-md-6 mb-4">
                <div class="product-image-container">
                    @if($product->image)
                    <img src="{{ asset('uploads/'.$product->image) }}" 
                         class="img-fluid rounded shadow" 
                         alt="{{ $product->name }}">
                    @else
                    <img src="https://via.placeholder.com/500x400" 
                         class="img-fluid rounded shadow" 
                         alt="No image available">
                    @endif
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-md-6">
                <h1 class="mb-3">{{ $product->name }}</h1>
                <p class="text-muted mb-3">Category: {{ $product->category->name }}</p>
                <h2 class="text-primary mb-4">${{ number_format($product->price, 2) }}</h2>
                
                <div class="mb-4">
                    <h5>Description</h5>
                    <p>{{ $product->description }}</p>
                </div>

                <div class="mb-4">
                    <label for="quantity" class="form-label">Quantity</label>
                    <div class="input-group" style="max-width: 200px;">
                        <button class="btn btn-outline-secondary" type="button" onclick="decreaseQuantity()">-</button>
                        <input type="number" class="form-control text-center" id="quantity" value="1" min="1">
                        <button class="btn btn-outline-secondary" type="button" onclick="increaseQuantity()">+</button>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-block mb-4">
                    <button class="btn btn-primary btn-lg me-2" onclick="addToCart()">
                        <i class="fas fa-cart-plus me-2"></i>Add to Cart
                    </button>
                    <button class="btn btn-outline-secondary btn-lg" onclick="addToWishlist()">
                        <i class="fas fa-heart me-2"></i>Add to Wishlist
                    </button>
                </div>

                <div class="product-meta">
                    <p><strong>SKU:</strong> PROD{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</p>
                    <p><strong>Availability:</strong> <span class="text-success">In Stock</span></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <section class="bg-light py-5">
        <div class="container">
            <h3 class="mb-4">Related Products</h3>
            <div class="row">
                @foreach($relatedProducts as $relatedProduct)
                <div class="col-md-3 mb-4">
                    <div class="card product-card h-100">
                        @if($relatedProduct->image)
                        <img src="{{ asset('uploads/'.$relatedProduct->image) }}" 
                             class="card-img-top product-img" 
                             alt="{{ $relatedProduct->name }}">
                        @else
                        <img src="https://via.placeholder.com/300" 
                             class="card-img-top product-img" 
                             alt="No image available">
                        @endif
                        <div class="card-body">
                            <h6 class="card-title">{{ $relatedProduct->name }}</h6>
                            <p class="text-primary fw-bold">${{ number_format($relatedProduct->price, 2) }}</p>
                            <a href="{{ route('frontend.product', $relatedProduct->id) }}" class="btn btn-outline-primary btn-sm">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection

@push('styles')
<style>
.product-image-container {
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
}

.product-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.product-img {
    height: 150px;
    object-fit: cover;
}

.breadcrumb {
    background: none;
    padding: 0;
    margin-bottom: 30px;
}

.breadcrumb-item a {
    color: #6c757d;
    text-decoration: none;
}

.breadcrumb-item a:hover {
    color: #495057;
}

.product-meta {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-top: 20px;
}
</style>
@endpush

@push('scripts')
<script>
function decreaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    if (quantityInput.value > 1) {
        quantityInput.value = parseInt(quantityInput.value) - 1;
    }
}

function increaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    quantityInput.value = parseInt(quantityInput.value) + 1;
}

function addToCart() {
    const quantity = document.getElementById('quantity').value;
    const productId = {{ $product->id }};
    
    // Add to cart logic here
    alert(`Added ${quantity} ${quantity > 1 ? 'items' : 'item'} to cart!`);
}

function addToWishlist() {
    const productId = {{ $product->id }};
    
    // Add to wishlist logic here
    alert('Added to wishlist!');
}
</script>
@endpush 
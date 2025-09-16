@extends('layouts.frontend')

@section('title', 'Kitchenware Products - ShopEasy')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container text-center hero-content">
            <h1 class="display-4 fw-bold mb-4">Kitchenware Products</h1>
            <p class="lead mb-4">Discover quality kitchen essentials</p>
        </div>
    </section>

    <!-- Products Section -->
    <section class="container py-5">
        <h2 class="text-center mb-5">Kitchenware Products</h2>
        <div class="row">
            @forelse($products as $product)
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card product-card h-100">
                    @if($product->image)
                    <img src="{{ asset('uploads/'.$product->image) }}" class="card-img-top product-img" alt="{{ $product->name }}">
                    @else
                    <img src="https://via.placeholder.com/300" class="card-img-top product-img" alt="No image available">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">{{ Str::limit($product->description, 80) }}</p>
                        <p class="text-primary fw-bold price">${{ number_format($product->price, 2) }}</p>
                        <div class="product-buttons">
                            <a href="{{ route('frontend.product', $product->id) }}" class="btn btn-outline-primary">
                                <i class="fas fa-eye me-1"></i> Details
                            </a>
                            <button class="btn btn-outline-secondary add-to-wishlist" 
                                    data-product-id="{{ $product->id }}"
                                    title="Add to wishlist">
                                <i class="fas fa-heart"></i>
                            </button>
                            <button class="btn btn-primary add-to-cart" 
                                    data-product-id="{{ $product->id }}"
                                    title="Add to cart">
                                <i class="fas fa-cart-plus me-1"></i> Add
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <h5 class="text-muted">No kitchenware products available</h5>
                <p class="text-muted">Check back later for new kitchenware products!</p>
            </div>
            @endforelse
        </div>
    </section>
@endsection

@push('styles')
<style>
.hero-section {
    background: url('{{ asset("uploads/t1.jpg") }}') no-repeat center center/cover;
    height: 60vh;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    margin-bottom: 30px;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.6);
}

.hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
}

.hero-content h1 {
    font-size: 3rem;
    font-weight: 700;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    margin-bottom: 1rem;
}

.hero-content p {
    font-size: 1.2rem;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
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
    height: 200px;
    object-fit: cover;
}

.product-buttons {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
}

.product-buttons .btn {
    flex: 1;
    min-width: 80px;
}
</style>
@endpush 
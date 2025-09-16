@extends('layouts.frontend')

@section('title', 'ShopEasy - Home')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container text-center hero-content">
            <h1 class="display-4 fw-bold mb-4">Welcome to ShopEasy</h1>
            <p class="lead mb-4">Your one-stop shop for all your needs</p>
            <a href="#products" class="btn btn-primary btn-lg">Shop Now</a>
        </div>
    </section>

    <!-- Products Section -->
    <section class="container py-5" id="products">
        <h2 class="text-center mb-5">Featured Products</h2>
        <div class="row">
            @forelse($products as $product)
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card product-card h-100">
                    @if($product->image)
                    <img src="{{ asset('uploads/'.$product->image) }}" 
                         class="card-img-top product-img" 
                         alt="{{ $product->name }}">
                    @else
                    <img src="https://via.placeholder.com/300" 
                         class="card-img-top product-img" 
                         alt="No image available">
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
                <h5 class="text-muted">No products available</h5>
                <p class="text-muted">Check back later for new products!</p>
            </div>
            @endforelse
        </div>
    </section>

    <!-- About Us Section -->
    <section class="about-section bg-light py-5" id="about">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h2 class="mb-4">About ShopEasy</h2>
                    <p class="lead">Your trusted online shopping destination since 2010.</p>
                    <p>ShopEasy was founded with a simple mission: to make online shopping easy, convenient, and
                        enjoyable for everyone. We've grown from a small startup to one of the leading e-commerce
                        platforms, serving millions of customers worldwide.</p>
                    <p>Our team of dedicated professionals works tirelessly to bring you the best products at
                        competitive prices, with fast shipping and exceptional customer service.</p>
                </div>
                <div class="col-lg-6">
                    <img src="{{ asset('uploads/about.jpg') }}"
                        class="img-fluid rounded shadow" alt="Retail Team">
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-md-4">
                    <div class="text-center">
                        <i class="fas fa-shipping-fast fa-3x mb-3 text-primary"></i>
                        <h4>Fast Shipping</h4>
                        <p>We deliver most orders within 2-3 business days with our premium shipping partners.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <i class="fas fa-undo fa-3x mb-3 text-primary"></i>
                        <h4>Easy Returns</h4>
                        <p>Not satisfied? Return most items within 30 days for a full refund, no questions asked.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <i class="fas fa-headset fa-3x mb-3 text-primary"></i>
                        <h4>24/7 Support</h4>
                        <p>Our customer service team is available around the clock to assist you with any questions.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
<style>
.hero-section {
    background: url('{{ asset("uploads/home.jpg") }}') no-repeat center center/cover;
    height: 100vh;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    margin-bottom: 50px;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
}

.hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
}

.hero-content h1 {
    font-size: 3.5rem;
    font-weight: 700;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    margin-bottom: 1.5rem;
}

.hero-content p {
    font-size: 1.3rem;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    margin-bottom: 2rem;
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

.about-section {
    margin-top: 50px;
}
</style>
@endpush 
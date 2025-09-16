@extends('layouts.frontend')
@section('title', 'Search Results')
@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Search Results</h1>
        @if(isset($previousUrl))
            <a href="{{ $previousUrl }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Back</a>
        @endif
    </div>
    <form class="mb-4" action="{{ url()->current() }}" method="GET">
        <div class="input-group">
            <input class="form-control" type="search" name="q" placeholder="Search products..." value="{{ $query ?? '' }}" aria-label="Search">
            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
        </div>
    </form>
    @if($products->count())
        <div class="row">
            @foreach($products as $product)
                <div class="col-md-4 col-lg-3 mb-4">
                    <div class="card product-card h-100">
                        <img src="{{ asset('uploads/' . $product->image) }}" class="card-img-top product-img" alt="{{ $product->name }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="text-primary fw-bold price">${{ number_format($product->price, 2) }}</p>
                            <p class="card-text">{{ Str::limit($product->description, 60) }}</p>
                            <div class="product-buttons">
                                <button class="btn btn-outline-secondary add-to-wishlist" data-product-id="{{ $product->id }}">
                                    <i class="fas fa-heart"></i>
                                </button>
                                <button class="btn btn-primary add-to-cart" data-product-id="{{ $product->id }}">
                                    <i class="fas fa-cart-plus me-1"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">No products found for "<strong>{{ $query }}</strong>".</div>
    @endif
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Re-initialize wishlist/cart buttons if needed
    });
</script>
@endsection 
@extends('layouts.frontend')
@section('title', 'Your Wishlist')
@section('content')
<div class="container py-5">
    <h1 class="mb-4 text-center">Your Wishlist</h1>
    
    <div class="row" id="wishlistProductsContainer">
        <!-- Wishlist items will be rendered here by JavaScript -->
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    renderWishlistPage();
});
</script>
@endsection
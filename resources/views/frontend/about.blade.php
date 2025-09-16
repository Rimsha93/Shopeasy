@extends('layouts.frontend')

@section('title', 'About Us - ShopEasy')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">About ShopEasy</h1>
            <p class="lead">Your trusted online shopping destination since 2010</p>
        </div>
    </section>

    <!-- About Content -->
    <section class="container py-5">
        <div class="row">
            <div class="col-lg-6">
                <h2 class="mb-4">Our Story</h2>
                <p class="lead">ShopEasy was founded with a simple mission: to make online shopping easy, convenient, and enjoyable for everyone.</p>
                <p>We've grown from a small startup to one of the leading e-commerce platforms, serving millions of customers worldwide. Our journey began with a vision to create a seamless shopping experience that combines quality products, competitive prices, and exceptional customer service.</p>
                <p>Today, we're proud to offer a wide range of products across multiple categories including technology, fashion, and kitchenware, all carefully curated to meet our customers' diverse needs.</p>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('uploads/about.jpg') }}" class="img-fluid rounded shadow" alt="ShopEasy Team">
            </div>
        </div>
    </section>

    <!-- Mission & Values -->
    <section class="bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="text-center">
                        <i class="fas fa-bullseye fa-3x mb-3 text-primary"></i>
                        <h3>Our Mission</h3>
                        <p>To provide our customers with the best online shopping experience by offering quality products, competitive prices, and exceptional customer service.</p>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="text-center">
                        <i class="fas fa-eye fa-3x mb-3 text-primary"></i>
                        <h3>Our Vision</h3>
                        <p>To become the most trusted and preferred online shopping destination for customers worldwide.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values -->
    <section class="container py-5">
        <h2 class="text-center mb-5">Our Values</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <i class="fas fa-heart fa-3x mb-3 text-primary"></i>
                    <h4>Customer First</h4>
                    <p>We put our customers at the heart of everything we do, ensuring their satisfaction is our top priority.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <i class="fas fa-shield-alt fa-3x mb-3 text-primary"></i>
                    <h4>Quality Assurance</h4>
                    <p>We maintain the highest standards of quality in all our products and services.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <i class="fas fa-handshake fa-3x mb-3 text-primary"></i>
                    <h4>Trust & Transparency</h4>
                    <p>We believe in building long-term relationships based on trust, honesty, and transparency.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-5">Our Team</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <img src="https://via.placeholder.com/150" class="rounded-circle mb-3" alt="Team Member">
                        <h5>John Doe</h5>
                        <p class="text-muted">CEO & Founder</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <img src="https://via.placeholder.com/150" class="rounded-circle mb-3" alt="Team Member">
                        <h5>Jane Smith</h5>
                        <p class="text-muted">Head of Operations</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <img src="https://via.placeholder.com/150" class="rounded-circle mb-3" alt="Team Member">
                        <h5>Mike Johnson</h5>
                        <p class="text-muted">Head of Technology</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
<style>
.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 80px 0;
    margin-bottom: 30px;
}
</style>
@endpush 
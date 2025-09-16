@extends('layouts.frontend')
@section('title', 'Privacy Policy - ShopEasy')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="mb-4 text-center text-primary">Privacy Policy</h1>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Your Privacy</h5>
                    <p>We respect your privacy and are committed to protecting your personal information. We do not sell or share your data with third parties except as required to process your orders or by law.</p>
                    <h5 class="card-title mt-4">Information We Collect</h5>
                    <ul>
                        <li>Name, email, and contact details</li>
                        <li>Order and payment information</li>
                        <li>Usage data for improving our services</li>
                    </ul>
                    <h5 class="card-title mt-4">How We Use Your Information</h5>
                    <ul>
                        <li>To process orders and provide customer service</li>
                        <li>To improve our website and services</li>
                        <li>To send order updates and promotions (with your consent)</li>
                    </ul>
                    <h5 class="card-title mt-4">Contact Us</h5>
                    <p>If you have any questions about our privacy policy, please <a href="{{ route('frontend.contact') }}">contact us</a>.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 
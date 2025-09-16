@extends('layouts.frontend')
@section('title', 'Shipping Policy - ShopEasy')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="mb-4 text-center text-primary">Shipping Policy</h1>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Shipping Options</h5>
                    <ul>
                        <li>Standard Shipping: 3-5 business days</li>
                        <li>Express Shipping: 1-2 business days</li>
                        <li>International Shipping: 7-14 business days</li>
                    </ul>
                    <h5 class="card-title mt-4">Order Processing</h5>
                    <p>Orders are processed within 24 hours on business days. You will receive a tracking number once your order ships.</p>
                    <h5 class="card-title mt-4">Shipping Costs</h5>
                    <p>Free standard shipping on orders over $50. Shipping costs for other orders are calculated at checkout.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 
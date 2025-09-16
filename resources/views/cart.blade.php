@extends('layouts.frontend')
@section('title', 'Your Cart')
@section('content')
<div class="container py-5">
    <h1 class="mb-4 text-center">Your Shopping Cart</h1>
    
    <div class="row">
        <div class="col-lg-8">
            <div id="cartItemsContainer">
                <!-- Cart items will be rendered here by JavaScript -->
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div id="orderSummaryItems">
                        <!-- Order summary items will be rendered here -->
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span id="orderSubtotal">$0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax (10%):</span>
                        <span id="orderTax">$0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong id="orderTotal">$0.00</strong>
                    </div>
                    <button id="checkoutBtn" class="btn btn-primary w-100" disabled>
                        <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Order Modal -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="orderModalLabel">Complete Your Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="orderFormContent">
                    <form>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="orderName" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="orderName" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="orderEmail" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="orderEmail" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="orderAddress" class="form-label">Shipping Address *</label>
                            <textarea class="form-control" id="orderAddress" rows="3" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="orderPhone" class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" id="orderPhone" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="orderPayment" class="form-label">Payment Method *</label>
                                <select class="form-control" id="orderPayment" required>
                                    <option value="">Select payment method</option>
                                    <option value="credit_card">Credit Card</option>
                                    <option value="debit_card">Debit Card</option>
                                    <option value="paypal">PayPal</option>
                                    <option value="cash_on_delivery">Cash on Delivery</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="orderNotes" class="form-label">Order Notes (Optional)</label>
                            <textarea class="form-control" id="orderNotes" rows="2"></textarea>
                        </div>
                    </form>
                </div>
                <div id="orderSuccessContent" class="text-center d-none">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h4>Order Placed Successfully!</h4>
                    <p>Your order number is: <strong id="orderNumber"></strong></p>
                    <p>We'll send you an email confirmation shortly.</p>
                </div>
            </div>
            <div class="modal-footer" id="orderFormFooter">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="placeOrderBtn">Place Order</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    renderCartPage();
    
    // Setup checkout button
    document.getElementById('checkoutBtn').addEventListener('click', function() {
        if (cart.length === 0) {
            showToast('toast', 'Your cart is empty');
            return;
        }
        
        if (!currentUser) {
            showToast('toast', 'Please login to proceed to checkout');
            new bootstrap.Modal(document.getElementById('loginModal')).show();
            return;
        }
        
        // Pre-fill user info if available
        if (currentUser) {
            document.getElementById('orderName').value = currentUser.name || '';
            document.getElementById('orderEmail').value = currentUser.email || '';
        }
        
        updateOrderSummary();
        new bootstrap.Modal(document.getElementById('orderModal')).show();
    });
    
    // Setup place order button
    document.getElementById('placeOrderBtn').addEventListener('click', function() {
        const requiredFields = ['orderName', 'orderEmail', 'orderAddress', 'orderPhone', 'orderPayment'];
        let isValid = true;

        requiredFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (!field.value) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });

        if (!isValid) {
            showToast('toast', 'Please fill in all required fields');
            return;
        }

        const orderNumber = 'ORD-' + Math.floor(Math.random() * 1000000);
        document.getElementById('orderNumber').textContent = orderNumber;

        document.getElementById('orderFormContent').classList.add('d-none');
        document.getElementById('orderFormFooter').classList.add('d-none');
        document.getElementById('orderSuccessContent').classList.remove('d-none');

        // Clear cart
        cart = [];
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartUI();
        
        // Close modal after 3 seconds
        setTimeout(() => {
            bootstrap.Modal.getInstance(document.getElementById('orderModal')).hide();
            window.location.href = '/';
        }, 3000);
    });
});
</script>
@endsection
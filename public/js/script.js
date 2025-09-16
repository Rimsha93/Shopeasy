// Application State
let cart = JSON.parse(localStorage.getItem('cart')) || [];
let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
let currentUser = JSON.parse(localStorage.getItem('currentUser')) || null;

// Initialize the application
document.addEventListener('DOMContentLoaded', function() {
    updateCartUI();
    updateWishlistUI();
    updateUserUI();
    setupEventListeners();
    initTooltips();
    initializeWishlistButtons();
    initializeSearch();
    
    // Handle view all buttons if on wishlist or cart pages
    if (document.getElementById('viewWishlistBtn')) {
        document.getElementById('viewWishlistBtn').addEventListener('click', function() {
            window.location.href = "/wishlist";
        });
    }
    
    if (document.getElementById('viewCartBtn')) {
        document.getElementById('viewCartBtn').addEventListener('click', function() {
            window.location.href = "/cart";
        });
    }
});

function initializeWishlistButtons() {
    document.querySelectorAll('.add-to-wishlist').forEach(button => {
        const productId = button.getAttribute('data-product-id');
        if (wishlist.some(item => item.id === productId)) {
            button.classList.add('active');
        }
    });
}

function initializeSearch() {
    const searchInput = document.querySelector('input[name="q"]');
    if (searchInput) {
        // Add search suggestions functionality
        searchInput.addEventListener('input', function() {
            const query = this.value.trim();
            if (query.length >= 2) {
                // You can implement AJAX search suggestions here
                // For now, we'll just add a visual indicator
                this.style.borderColor = '#6c5ce7';
            } else {
                this.style.borderColor = '';
            }
        });

        // Add search on Enter key
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const form = this.closest('form');
                if (form) {
                    form.submit();
                }
            }
        });
    }
}

function setupEventListeners() {
    // Event Delegation for dynamic elements
    document.addEventListener('click', function(e) {
        // View Details Button
        if (e.target.closest('.view-details')) {
            const button = e.target.closest('.view-details');
            showProductDetails(button);
        }

        // Add to Cart Button
        if (e.target.closest('.add-to-cart')) {
            const button = e.target.closest('.add-to-cart');
            const productId = button.getAttribute('data-product-id');
            addToCart(productId, 1);
        }

        // Wishlist Button
        if (e.target.closest('.add-to-wishlist')) {
            const button = e.target.closest('.add-to-wishlist');
            const productId = button.getAttribute('data-product-id');
            toggleWishlist(productId);
            
            // If on wishlist page, refresh the display after toggle
            if (window.location.pathname.includes('/wishlist')) {
                renderWishlistPage();
            }
        }
        
        // View All Wishlist Button (for offcanvas)
        if (e.target.closest('#viewWishlistBtn')) {
            window.location.href = "/wishlist";
        }
        
        // View All Cart Button (for offcanvas)
        if (e.target.closest('#viewCartBtn')) {
            window.location.href = "/cart";
        }
    });

    // Checkout Button
    document.getElementById('checkoutBtn')?.addEventListener('click', handleCheckout);

    // Login Form
    document.getElementById('loginForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        handleLogin();
    });

    // Register Form
    document.getElementById('registerForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        handleRegister();
    });

    // Logout Button
    document.getElementById('logoutBtn')?.addEventListener('click', handleLogout);

    // Modal Add to Cart
    document.getElementById('addToCartBtn')?.addEventListener('click', function() {
        const productId = this.getAttribute('data-product-id');
        const quantity = parseInt(document.getElementById('productQuantity').value) || 1;
        addToCart(productId, quantity);
        bootstrap.Modal.getInstance(document.getElementById('productDetailModal')).hide();
    });

    // Place Order Button
    document.getElementById('placeOrderBtn')?.addEventListener('click', handlePlaceOrder);

    // Clear guest cart on page exit
    window.addEventListener('beforeunload', function() {
        if (!currentUser) localStorage.removeItem('cart');
    });

    // Add smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add loading states to buttons
    document.querySelectorAll('.btn').forEach(button => {
        button.addEventListener('click', function() {
            if (!this.classList.contains('btn-loading')) {
                this.classList.add('btn-loading');
                this.disabled = true;
                
                setTimeout(() => {
                    this.classList.remove('btn-loading');
                    this.disabled = false;
                }, 2000);
            }
        });
    });
}

function initTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Product Details Modal
function showProductDetails(button) {
    const productId = button.getAttribute('data-product-id');
    const productName = button.getAttribute('data-product-name');
    const productPrice = button.getAttribute('data-product-price');
    const productDescription = button.getAttribute('data-product-description');
    const productImage = button.getAttribute('data-product-image');
    
    document.getElementById('modalProductName').textContent = productName;
    document.getElementById('modalProductPrice').textContent = `$${parseFloat(productPrice).toFixed(2)}`;
    document.getElementById('modalProductDescription').textContent = productDescription;
    document.getElementById('modalProductImage').src = productImage;
    document.getElementById('addToCartBtn').setAttribute('data-product-id', productId);
    document.getElementById('productQuantity').value = 1;

    new bootstrap.Modal(document.getElementById('productDetailModal')).show();
}

// Cart Functions
function addToCart(productId, quantity = 1) {
    // Try to find the product in wishlist first (for wishlist page)
    let product = wishlist.find(item => item.id === productId);
    
    // If not in wishlist, try to find it in the DOM (for index page)
    if (!product) {
        const button = document.querySelector(`.add-to-cart[data-product-id="${productId}"]`);
        if (!button) return;

        const productCard = button.closest('.product-card');
        product = {
            id: productId,
            name: productCard.querySelector('.card-title').textContent,
            price: parseFloat(productCard.querySelector('.price').textContent.replace('$', '')),
            image: productCard.querySelector('.product-img').src
        };
    }

    const existingItem = cart.find(item => item.id === productId);

    if (existingItem) {
        existingItem.quantity += quantity;
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            price: product.price,
            image: product.image,
            quantity: quantity
        });
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartUI();
    showToast('cartToast', `${quantity} ${product.name} added to cart`);
    
    // Add animation to cart icon
    const cartIcon = document.querySelector('.cart-icon');
    if (cartIcon) {
        cartIcon.style.transform = 'scale(1.2)';
        setTimeout(() => {
            cartIcon.style.transform = '';
        }, 200);
    }
}

function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartUI();
    
    // If on cart page, refresh the display
    if (window.location.pathname.includes('/cart')) {
        renderCartPage();
    }
}

function updateCartQuantity(productId, newQuantity) {
    const item = cart.find(item => item.id === productId);
    if (item) {
        item.quantity = Math.max(1, newQuantity);
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartUI();
        
        // If on cart page, refresh the display
        if (window.location.pathname.includes('/cart')) {
            renderCartPage();
        }
    }
}

function calculateCartTotal() {
    return cart.reduce((total, item) => total + (item.price * item.quantity), 0);
}

function updateCartUI() {
    const cartCountElements = document.querySelectorAll('.cart-count');
    const emptyCartElement = document.getElementById('emptyCart');
    const cartContentElement = document.getElementById('cartContent');
    const cartItemsElement = document.getElementById('cartItems');
    const cartTotalElement = document.getElementById('cartTotal');
    // Modal elements
    const cartModalItems = document.getElementById('cartModalItems');
    const cartModalTotal = document.getElementById('cartModalTotal');
    const emptyCartModal = document.getElementById('emptyCartModal');
    const cartModalContent = document.getElementById('cartModalContent');

    const itemCount = cart.reduce((count, item) => count + item.quantity, 0);
    
    // Update all cart count elements
    cartCountElements.forEach(element => {
        element.textContent = itemCount;
        element.classList.toggle('d-none', itemCount === 0);
    });

    // Page rendering
    if (cartItemsElement && emptyCartElement && cartContentElement) {
        if (cart.length > 0) {
            emptyCartElement.classList.add('d-none');
            cartContentElement.classList.remove('d-none');
            cartItemsElement.innerHTML = cart.map(item => `
                <div class="list-group-item border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <img src="${item.image}" class="rounded me-3" width="60" height="60" alt="${item.name}">
                            <div>
                                <h6 class="mb-1">${item.name}</h6>
                                <p class="mb-1 text-muted">$${item.price.toFixed(2)}</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <input type="number" min="1" value="${item.quantity}" 
                                class="form-control form-control-sm me-2" style="width: 60px;" 
                                onchange="updateCartQuantity('${item.id}', this.value)">
                            <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart('${item.id}')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
            if (cartTotalElement) {
                cartTotalElement.textContent = `$${calculateCartTotal().toFixed(2)}`;
            }
        } else {
            emptyCartElement.classList.remove('d-none');
            cartContentElement.classList.add('d-none');
        }
    }
    // Modal rendering
    renderCartModal();
}

function renderCartModal() {
    const cartModalItems = document.getElementById('cartModalItems');
    const cartModalTotal = document.getElementById('cartModalTotal');
    const emptyCartModal = document.getElementById('emptyCartModal');
    const cartModalContent = document.getElementById('cartModalContent');
    if (!cartModalItems || !cartModalTotal || !emptyCartModal || !cartModalContent) return;
    if (cart.length > 0) {
        emptyCartModal.classList.add('d-none');
        cartModalContent.classList.remove('d-none');
        cartModalItems.innerHTML = cart.map(item => `
            <div class="list-group-item border-bottom">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <img src="${item.image}" class="rounded me-3" width="60" height="60" alt="${item.name}">
                        <div>
                            <h6 class="mb-1">${item.name}</h6>
                            <p class="mb-1 text-muted">$${item.price.toFixed(2)}</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <input type="number" min="1" value="${item.quantity}" 
                            class="form-control form-control-sm me-2" style="width: 60px;" 
                            onchange="updateCartQuantity('${item.id}', this.value)">
                        <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart('${item.id}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `).join('');
        cartModalTotal.textContent = `$${calculateCartTotal().toFixed(2)}`;
    } else {
        emptyCartModal.classList.remove('d-none');
        cartModalContent.classList.add('d-none');
    }
}

// Wishlist Functions
function toggleWishlist(productId) {
    let product;
    const button = document.querySelector(`.add-to-wishlist[data-product-id="${productId}"]`);
    
    // Try to find product in cart (for cart page)
    product = cart.find(item => item.id === productId);
    
    // If not in cart, try to find it in the DOM (for index page)
    if (!product && button) {
        const productCard = button.closest('.product-card');
        product = {
            id: productId,
            name: productCard.querySelector('.card-title').textContent,
            price: parseFloat(productCard.querySelector('.price').textContent.replace('$', '')),
            image: productCard.querySelector('.product-img').src
        };
    }

    const existingItemIndex = wishlist.findIndex(item => item.id === productId);

    if (existingItemIndex !== -1) {
        wishlist.splice(existingItemIndex, 1);
        if (button) button.classList.remove('active');
        showToast('wishlistToast', `${product.name} removed from wishlist`);
    } else {
        wishlist.push({
            id: product.id,
            name: product.name,
            price: product.price,
            image: product.image
        });
        if (button) button.classList.add('active');
        showToast('wishlistToast', `${product.name} added to wishlist`);
    }

    localStorage.setItem('wishlist', JSON.stringify(wishlist));
    updateWishlistUI();
    
    // Add animation to wishlist icon
    const wishlistIcon = document.querySelector('.wishlist-icon');
    if (wishlistIcon) {
        wishlistIcon.style.transform = 'scale(1.2)';
        setTimeout(() => {
            wishlistIcon.style.transform = '';
        }, 200);
    }
}

function updateWishlistUI() {
    const wishlistCountElements = document.querySelectorAll('.wishlist-count');
    const emptyWishlistElement = document.getElementById('emptyWishlist');
    const wishlistContentElement = document.getElementById('wishlistContent');
    const wishlistItemsElement = document.getElementById('wishlistItems');
    // Modal elements
    const wishlistModalItems = document.getElementById('wishlistModalItems');
    const emptyWishlistModal = document.getElementById('emptyWishlistModal');
    const wishlistModalContent = document.getElementById('wishlistModalContent');

    // Update all wishlist count elements
    wishlistCountElements.forEach(element => {
        element.textContent = wishlist.length;
        element.classList.toggle('d-none', wishlist.length === 0);
    });

    // Page rendering
    if (wishlistItemsElement && emptyWishlistElement && wishlistContentElement) {
        if (wishlist.length > 0) {
            emptyWishlistElement.classList.add('d-none');
            wishlistContentElement.classList.remove('d-none');
            wishlistItemsElement.innerHTML = wishlist.map(item => `
                <div class="list-group-item border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <img src="${item.image}" class="rounded me-3" width="60" height="60" alt="${item.name}">
                            <div>
                                <h6 class="mb-1">${item.name}</h6>
                                <p class="mb-1 text-muted">$${item.price.toFixed(2)}</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <button class="btn btn-sm btn-outline-primary me-2" onclick="addToCart('${item.id}', 1)">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="toggleWishlist('${item.id}')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
        } else {
            emptyWishlistElement.classList.remove('d-none');
            wishlistContentElement.classList.add('d-none');
        }
    }
    // Modal rendering
    renderWishlistModal();
}

function renderWishlistModal() {
    const wishlistModalItems = document.getElementById('wishlistModalItems');
    const emptyWishlistModal = document.getElementById('emptyWishlistModal');
    const wishlistModalContent = document.getElementById('wishlistModalContent');
    if (!wishlistModalItems || !emptyWishlistModal || !wishlistModalContent) return;
    if (wishlist.length > 0) {
        emptyWishlistModal.classList.add('d-none');
        wishlistModalContent.classList.remove('d-none');
        wishlistModalItems.innerHTML = wishlist.map(item => `
            <div class="list-group-item border-bottom">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <img src="${item.image}" class="rounded me-3" width="60" height="60" alt="${item.name}">
                        <div>
                            <h6 class="mb-1">${item.name}</h6>
                            <p class="mb-1 text-muted">$${item.price.toFixed(2)}</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <button class="btn btn-sm btn-outline-primary me-2" onclick="addToCart('${item.id}', 1)">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="toggleWishlist('${item.id}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `).join('');
    } else {
        emptyWishlistModal.classList.remove('d-none');
        wishlistModalContent.classList.add('d-none');
    }
}

// User Functions
function handleLogin() {
    const email = document.getElementById('loginEmail').value;
    const password = document.getElementById('loginPassword').value;

    if (email && password) {
        currentUser = { email, name: email.split('@')[0] };
        localStorage.setItem('currentUser', JSON.stringify(currentUser));
        updateUserUI();
        
        document.getElementById('loginEmail').value = '';
        document.getElementById('loginPassword').value = '';
        
        bootstrap.Modal.getInstance(document.getElementById('loginModal'))?.hide();
        showToast('toast', 'Login successful!');
    } else {
        showToast('toast', 'Please enter both email and password');
    }
}

function handleRegister() {
    const name = document.getElementById('registerName').value;
    const email = document.getElementById('registerEmail').value;
    const password = document.getElementById('registerPassword').value;
    const confirmPassword = document.getElementById('registerConfirmPassword').value;

    if (password !== confirmPassword) {
        showToast('toast', 'Passwords do not match');
        return;
    }

    if (name && email && password) {
        currentUser = { email, name };
        localStorage.setItem('currentUser', JSON.stringify(currentUser));
        updateUserUI();
        
        document.getElementById('registerName').value = '';
        document.getElementById('registerEmail').value = '';
        document.getElementById('registerPassword').value = '';
        document.getElementById('registerConfirmPassword').value = '';
        
        bootstrap.Modal.getInstance(document.getElementById('registerModal'))?.hide();
        showToast('toast', 'Registration successful!');
    } else {
        showToast('toast', 'Please fill in all fields');
    }
}

function handleLogout() {
    currentUser = null;
    localStorage.removeItem('currentUser');
    updateUserUI();
    showToast('toast', 'You have been logged out');
}

function handleFrontendLogout() {
    currentUser = null;
    localStorage.removeItem('currentUser');
    updateUserUI();
    showToast('toast', 'You have been logged out');
}

function updateUserUI() {
    const frontendUserDropdown = document.getElementById('frontendUserDropdown');
    const frontendUserDropdownText = document.getElementById('frontendUserDropdownText');
    const frontendLogoutDivider = document.getElementById('frontendLogoutDivider');
    const frontendLogoutItem = document.getElementById('frontendLogoutItem');

    if (frontendUserDropdown && frontendUserDropdownText) {
        if (currentUser) {
            frontendUserDropdownText.textContent = currentUser.name || currentUser.email;
            if (frontendLogoutDivider) frontendLogoutDivider.classList.remove('d-none');
            if (frontendLogoutItem) frontendLogoutItem.classList.remove('d-none');
        } else {
            frontendUserDropdownText.textContent = 'Account';
            if (frontendLogoutDivider) frontendLogoutDivider.classList.add('d-none');
            if (frontendLogoutItem) frontendLogoutItem.classList.add('d-none');
        }
    }
}

// Checkout Functions
function handleCheckout() {
    if (!currentUser) {
        showToast('toast', 'Please login to proceed to checkout');
        bootstrap.Offcanvas.getInstance(document.getElementById('cartOffcanvas'))?.hide();
        new bootstrap.Modal(document.getElementById('loginModal')).show();
        return;
    }

    if (cart.length === 0) {
        showToast('toast', 'Your cart is empty');
        return;
    }

    if (currentUser) {
        document.getElementById('orderName').value = currentUser.name || '';
        document.getElementById('orderEmail').value = currentUser.email || '';
    }

    updateOrderSummary(); // Ensure totals are updated before showing modal

    document.getElementById('orderSuccessContent').classList.add('d-none');
    document.getElementById('orderFormContent').classList.remove('d-none');
    document.getElementById('orderFormFooter').classList.remove('d-none');

    bootstrap.Offcanvas.getInstance(document.getElementById('cartOffcanvas'))?.hide();
    new bootstrap.Modal(document.getElementById('orderModal')).show();
}

// Update the updateOrderSummary function
function updateOrderSummary() {
    const orderItemsElement = document.getElementById('orderItems');
    const orderSummaryItemsElement = document.getElementById('orderSummaryItems');
    
    if (orderItemsElement && orderSummaryItemsElement) {
        const itemsHTML = cart.map(item => `
            <div class="d-flex justify-content-between mb-2">
                <span>${item.name} (${item.quantity})</span>
                <span>$${(item.price * item.quantity).toFixed(2)}</span>
            </div>
        `).join('');

        orderItemsElement.innerHTML = itemsHTML;
        orderSummaryItemsElement.innerHTML = itemsHTML;

        const subtotal = calculateCartTotal();
        const shipping = 5.99;
        const tax = subtotal * 0.1;
        const total = subtotal + shipping + tax;

        // Update cart page totals
        document.getElementById('orderSubtotal').textContent = `$${subtotal.toFixed(2)}`;
        document.getElementById('orderTax').textContent = `$${tax.toFixed(2)}`;
        document.getElementById('orderTotal').textContent = `$${total.toFixed(2)}`;

        // Update modal totals
        document.getElementById('modalOrderSubtotal').textContent = `$${subtotal.toFixed(2)}`;
        document.getElementById('modalOrderShipping').textContent = `$${shipping.toFixed(2)}`;
        document.getElementById('modalOrderTax').textContent = `$${tax.toFixed(2)}`;
        document.getElementById('modalOrderTotal').textContent = `$${total.toFixed(2)}`;
    }
}

function handlePlaceOrder() {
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

    cart = [];
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartUI();
}

// Helper Functions
function showToast(toastId, message) {
    const toastElement = document.getElementById(toastId);
    if (toastElement) {
        const toastBody = toastElement.querySelector('.toast-body');
        if (toastBody) toastBody.textContent = message;
        new bootstrap.Toast(toastElement).show();
    }
}

// Page-specific rendering functions
function renderWishlistPage() {
    const container = document.getElementById('wishlistProductsContainer');
    if (!container) return;
    
    if (wishlist.length === 0) {
        container.innerHTML = `
            <div class="col-12 text-center">
                <div class="empty-wishlist">
                    <i class="fas fa-heart fa-3x text-muted mb-3"></i>
                    <h5>Your wishlist is empty</h5>
                    <p class="text-muted">Add products to your wishlist from the shop</p>
                    <a href="/#products" class="btn btn-primary">Continue Shopping</a>
                </div>
            </div>
        `;
        return;
    }

    container.innerHTML = wishlist.map(item => `
        <div class="col-md-4 col-lg-3 mb-4">
            <div class="card product-card h-100">
                <img src="${item.image}" class="card-img-top product-img" alt="${item.name}">
                <div class="card-body">
                    <h5 class="card-title">${item.name}</h5>
                    <p class="text-primary fw-bold price">$${item.price.toFixed(2)}</p>
                    <div class="product-buttons">
                        <button class="btn btn-outline-primary view-details" 
                                data-product-id="${item.id}"
                                data-product-name="${item.name}"
                                data-product-price="${item.price}"
                                data-product-description="Product description would go here"
                                data-product-image="${item.image}">
                            <i class="fas fa-eye me-1"></i> Details
                        </button>
                        <button class="btn btn-outline-secondary add-to-wishlist active" 
                                data-product-id="${item.id}"
                                title="Remove from wishlist">
                            <i class="fas fa-heart"></i>
                        </button>
                        <button class="btn btn-primary add-to-cart" 
                                data-product-id="${item.id}"
                                title="Add to cart">
                            <i class="fas fa-cart-plus me-1"></i> Add
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}

// Update the renderCartPage function
function renderCartPage() {
    const container = document.getElementById('cartItemsContainer');
    const summaryContainer = document.getElementById('orderSummaryItems');
    if (!container || !summaryContainer) return;
    
    if (cart.length === 0) {
        container.innerHTML = `
            <div class="col-12 text-center">
                <div class="empty-cart">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <h5>Your cart is empty</h5>
                    <p class="text-muted">Start shopping to add items to your cart</p>
                    <a href="/index#products" class="btn btn-primary">Continue Shopping</a>
                </div>
            </div>
        `;
        document.getElementById('checkoutBtn').disabled = true;
        return;
    }

    container.innerHTML = cart.map(item => `
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex">
                    <img src="${item.image}" class="rounded me-3" width="100" height="100" alt="${item.name}">
                    <div class="flex-grow-1">
                        <h5>${item.name}</h5>
                        <p class="text-muted">$${item.price.toFixed(2)}</p>
                        <div class="d-flex align-items-center">
                            <input type="number" min="1" value="${item.quantity}" 
                                class="form-control form-control-sm me-2" style="width: 70px;" 
                                onchange="updateCartQuantity('${item.id}', this.value)">
                            <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart('${item.id}')">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `).join('');

    updateOrderSummary(); // This will update both the cart and modal summaries
}

// Make functions available globally
window.removeFromCart = removeFromCart;
window.updateCartQuantity = updateCartQuantity;
window.toggleWishlist = toggleWishlist;
window.renderWishlistPage = renderWishlistPage;
window.renderCartPage = renderCartPage;
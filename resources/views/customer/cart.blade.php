@extends('layouts.app')

@section('title', '🛒 Shopping Cart - DistroZone')

@section('content')
@include('customer.partials._navbar')

<div class="container" style="padding: 2rem;">
    <h1>🛒 Your Shopping Cart</h1>
<style>
    body { background: #F8F9FA; }

    .navbar {
        background: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .nav-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 1rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo {
        font-size: 1.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .nav-menu {
        display: flex;
        gap: 2rem;
        list-style: none;
        align-items: center;
    }

    .nav-menu a {
        text-decoration: none;
        color: var(--dark);
        font-weight: 500;
        transition: color 0.3s;
    }

    .nav-menu a:hover {
        color: var(--primary);
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem;
    }

    .page-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .page-header h1 {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
    }

    .cart-container {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        align-items: start;
    }

    .cart-items {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    }

    .empty-cart {
        text-align: center;
        padding: 4rem 2rem;
        color: #999;
    }

    .empty-cart-icon {
        font-size: 5rem;
        margin-bottom: 1rem;
    }

    .cart-item {
        display: flex;
        gap: 1.5rem;
        padding: 1.5rem;
        background: #F8F9FA;
        border-radius: 15px;
        margin-bottom: 1rem;
        transition: all 0.3s;
    }

    .cart-item:hover {
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    .item-icon {
        font-size: 3rem;
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--light), var(--accent));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .item-details {
        flex: 1;
    }

    .item-name {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .item-meta {
        display: flex;
        gap: 1rem;
        margin-bottom: 0.5rem;
        color: #666;
        font-size: 0.9rem;
    }

    .item-price {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--secondary);
        margin-bottom: 1rem;
    }

    .quantity-control {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .qty-btn {
        width: 35px;
        height: 35px;
        border: none;
        background: white;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 700;
        transition: all 0.3s;
    }

    .qty-btn:hover {
        background: var(--primary);
        color: white;
    }

    .qty-input {
        width: 60px;
        text-align: center;
        padding: 0.5rem;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-weight: 600;
    }

    .remove-btn {
        padding: 0.5rem 1rem;
        background: var(--danger);
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }

    .remove-btn:hover {
        background: #DC2626;
    }

    .cart-summary {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        position: sticky;
        top: 100px;
    }

    .summary-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .summary-row:last-child {
        border-bottom: none;
        padding-top: 1rem;
        font-size: 1.3rem;
        font-weight: 700;
    }

    .checkout-btn {
        width: 100%;
        padding: 1.2rem;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1.1rem;
        cursor: pointer;
        margin-top: 1.5rem;
        transition: all 0.3s;
    }

    .checkout-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(158, 202, 214, 0.4);
    }

    .checkout-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .continue-shopping {
        display: block;
        text-align: center;
        margin-top: 1rem;
        color: var(--secondary);
        text-decoration: none;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .cart-container {
            grid-template-columns: 1fr;
        }
        
        .cart-summary {
            position: relative;
            top: 0;
        }
    }
</style>
@endsection

@section('content')
<!-- Navbar -->
<nav class="navbar">
    <div class="nav-container">
        <div class="logo">🛍️ DistroZone</div>
        <ul class="nav-menu">
            <li><a href="{{ route('customer.products') }}">Shop</a></li>
            <li><a href="{{ route('customer.orders') }}">Orders</a></li>
            <li><a href="{{ route('customer.profile') }}">Profile</a></li>
            <li><a href="#" onclick="logout()">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <div class="page-header">
        <h1>🛒 Shopping Cart</h1>
        <p style="color: #666;">Review your items before checkout</p>
    </div>

    <div class="cart-container">
        <!-- Cart Items -->
        <div class="cart-items">
            <div id="cartContent">
                <div class="empty-cart">
                    <div class="empty-cart-icon">🛒</div>
                    <h3>Your cart is empty</h3>
                    <p>Add some products to get started!</p>
                    <a href="{{ route('customer.products') }}" class="btn btn-primary" style="margin-top: 1rem;">
                        Browse Products
                    </a>
                </div>
            </div>
        </div>

        <!-- Cart Summary -->
        <div class="cart-summary" id="cartSummary" style="display: none;">
            <h3 class="summary-title">Order Summary</h3>
            
            <div class="summary-row">
                <span>Subtotal (<span id="totalItems">0</span> items)</span>
                <span id="subtotal">Rp 0</span>
            </div>
            
            <div class="summary-row">
                <strong>Total</strong>
                <strong id="total">Rp 0</strong>
            </div>

            <button class="checkout-btn" onclick="goToCheckout()">
                Proceed to Checkout
            </button>

            <a href="{{ route('customer.products') }}" class="continue-shopping">
                ← Continue Shopping
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');

    document.addEventListener('DOMContentLoaded', function() {
        displayCart();
    });

    function displayCart() {
        const cartContent = document.getElementById('cartContent');
        const cartSummary = document.getElementById('cartSummary');

        if (cart.length === 0) {
            cartContent.innerHTML = `
                <div class="empty-cart">
                    <div class="empty-cart-icon">🛒</div>
                    <h3>Your cart is empty</h3>
                    <p>Add some products to get started!</p>
                    <a href="{{ route('customer.products') }}" class="btn btn-primary" style="margin-top: 1rem;">
                        Browse Products
                    </a>
                </div>
            `;
            cartSummary.style.display = 'none';
            return;
        }

        // Show cart items
        cartContent.innerHTML = cart.map((item, index) => `
            <div class="cart-item">
                <div class="item-icon">${item.icon}</div>
                <div class="item-details">
                    <div class="item-name">${item.name}</div>
                    <div class="item-meta">
                        <span>Size: ${item.size}</span>
                        <span>Color: ${item.color}</span>
                    </div>
                    <div class="item-price">Rp ${(item.price * item.qty).toLocaleString()}</div>
                    <div style="display: flex; gap: 1rem; align-items: center;">
                        <div class="quantity-control">
                            <button class="qty-btn" onclick="updateQty(${index}, -1)">-</button>
                            <input type="number" class="qty-input" value="${item.qty}" min="1" onchange="setQty(${index}, this.value)" readonly>
                            <button class="qty-btn" onclick="updateQty(${index}, 1)">+</button>
                        </div>
                        <button class="remove-btn" onclick="removeItem(${index})">🗑️ Remove</button>
                    </div>
                </div>
            </div>
        `).join('');

        // Show summary
        cartSummary.style.display = 'block';
        updateSummary();
    }

    function updateSummary() {
        const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);

        document.getElementById('totalItems').textContent = totalItems;
        document.getElementById('subtotal').textContent = 'Rp ' + subtotal.toLocaleString();
        document.getElementById('total').textContent = 'Rp ' + subtotal.toLocaleString();
    }

    function updateQty(index, change) {
        cart[index].qty += change;
        if (cart[index].qty <= 0) {
            cart.splice(index, 1);
        }
        saveCart();
        displayCart();
    }

    function setQty(index, value) {
        const qty = parseInt(value);
        if (qty > 0) {
            cart[index].qty = qty;
            saveCart();
            displayCart();
        }
    }

    function removeItem(index) {
        if (confirm('Remove this item from cart?')) {
            cart.splice(index, 1);
            saveCart();
            displayCart();
        }
    }

    function saveCart() {
        localStorage.setItem('cart', JSON.stringify(cart));
    }

    function goToCheckout() {
        if (cart.length === 0) {
            alert('Your cart is empty!');
            return;
        }
        window.location.href = '{{ route("customer.checkout") }}';
    }

    function logout() {
        if (confirm('Yakin ingin logout?')) {
            localStorage.clear();
            window.location.href = '{{ route("login") }}';
        }
    }
</script>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Shop Products - DistroZone')

@section('styles')
<style>
    body {
        background: #F8F9FA;
    }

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

    .cart-btn {
        position: relative;
        background: var(--light);
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        font-weight: 600;
    }

    .cart-count {
        background: var(--danger);
        color: white;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        position: absolute;
        top: -5px;
        right: -5px;
    }

    .container {
        max-width: 1400px;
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
        margin-bottom: 1rem;
    }

    .filters-bar {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }

    .search-box {
        flex: 1;
        min-width: 300px;
        position: relative;
    }

    .search-input {
        width: 100%;
        padding: 1rem 1rem 1rem 3rem;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        font-size: 1rem;
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(158, 202, 214, 0.1);
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.2rem;
        color: #999;
    }

    .filter-group {
        display: flex;
        gap: 0.5rem;
    }

    .filter-btn {
        padding: 1rem 1.5rem;
        border: 2px solid #e0e0e0;
        background: white;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }

    .filter-btn.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .product-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        transition: all 0.3s;
        cursor: pointer;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.15);
    }

    .product-image {
        background: linear-gradient(135deg, var(--light), var(--accent));
        padding: 3rem;
        text-align: center;
        font-size: 5rem;
        position: relative;
        height: 250px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: var(--success);
        color: white;
        padding: 0.4rem 1rem;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .product-body {
        padding: 1.5rem;
    }

    .product-name {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .product-meta {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }

    .meta-tag {
        padding: 0.25rem 0.75rem;
        background: #F8F9FA;
        border-radius: 50px;
        font-size: 0.85rem;
        color: #666;
    }

    .product-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--secondary);
        margin-bottom: 1rem;
    }

    .product-stock {
        font-size: 0.9rem;
        color: var(--success);
        margin-bottom: 1rem;
    }

    .btn-add-cart {
        width: 100%;
        padding: 1rem;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-add-cart:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(158, 202, 214, 0.4);
    }

    .btn-add-cart:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .cart-sidebar {
        position: fixed;
        right: -400px;
        top: 0;
        width: 400px;
        height: 100vh;
        background: white;
        box-shadow: -4px 0 20px rgba(0,0,0,0.1);
        transition: right 0.3s;
        z-index: 1000;
        display: flex;
        flex-direction: column;
    }

    .cart-sidebar.show {
        right: 0;
    }

    .cart-header {
        padding: 1.5rem;
        border-bottom: 2px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .cart-items {
        flex: 1;
        overflow-y: auto;
        padding: 1rem;
    }

    .cart-item {
        background: #F8F9FA;
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 1rem;
        display: flex;
        gap: 1rem;
    }

    .cart-item-icon {
        font-size: 2rem;
    }

    .cart-item-info {
        flex: 1;
    }

    .cart-footer {
        padding: 1.5rem;
        border-top: 2px solid #f0f0f0;
    }

    .cart-total {
        display: flex;
        justify-content: space-between;
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 999;
    }

    .overlay.show {
        display: block;
    }

    @media (max-width: 768px) {
        .cart-sidebar {
            width: 100%;
            right: -100%;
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
            <li><a href="{{ route('customer.dashboard') }}">Home</a></li>
            <li><a href="{{ route('customer.products') }}">Shop</a></li>
            <li><a href="{{ route('customer.orders') }}">Orders</a></li>
            <li><a href="#" onclick="logout()">Logout</a></li>
        </ul>
        <div class="cart-btn" onclick="toggleCart()">
            🛒 Cart
            <span class="cart-count" id="cartCount">0</span>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container">
    <div class="page-header">
        <h1>Shop Our Collection</h1>
        <p style="color: #666; font-size: 1.1rem;">Discover premium distro t-shirts for your style</p>
    </div>

    <div class="filters-bar">
        <div class="search-box">
            <span class="search-icon">🔍</span>
            <input type="text" class="search-input" placeholder="Search products..." id="searchInput">
        </div>
        <div class="filter-group">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="pendek">Short Sleeve</button>
            <button class="filter-btn" data-filter="panjang">Long Sleeve</button>
        </div>
    </div>

    <div class="products-grid" id="productsGrid">
        <p style="text-align: center; color: #999; grid-column: 1/-1;">Loading products...</p>
    </div>
</div>

<!-- Cart Sidebar -->
<div class="overlay" id="cartOverlay" onclick="toggleCart()"></div>
<div class="cart-sidebar" id="cartSidebar">
    <div class="cart-header">
        <h3>Shopping Cart</h3>
        <button onclick="toggleCart()" style="border: none; background: none; font-size: 2rem; cursor: pointer;">×</button>
    </div>
    <div class="cart-items" id="cartItems">
        <p style="text-align: center; color: #999; padding: 2rem;">Your cart is empty</p>
    </div>
    <div class="cart-footer">
        <div class="cart-total">
            <span>Total:</span>
            <span id="cartTotal">Rp 0</span>
        </div>
        <button onclick="goToCheckout()" class="btn btn-primary" style="width: 100%;">
            Proceed to Checkout
        </button>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const token = localStorage.getItem('token');
    let products = [];
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');

    if (!token) {
        window.location.href = '{{ route("login") }}';
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadProducts();
        setupEventListeners();
        updateCartUI();
    });

    async function loadProducts() {
        try {
            const response = await fetch(window.API_BASE_URL + '/produk/public');
            const data = await response.json();
            if (data.success) {
                products = data.data;
                displayProducts(products);
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    function displayProducts(list) {
        const grid = document.getElementById('productsGrid');
        if (list.length === 0) {
            grid.innerHTML = '<p style="text-align: center; color: #999; grid-column: 1/-1;">No products found</p>';
            return;
        }

        grid.innerHTML = list.map(p => {
            const stock = p.stok?.qty_tersedia || 0;
            const inStock = stock > 0;
            return `
                <div class="product-card">
                    <div class="product-image">
                        ${inStock ? `<span class="product-badge">In Stock</span>` : ''}
                        ${p.type_kaos === 'panjang' ? '🎽' : '👕'}
                    </div>
                    <div class="product-body">
                        <div class="product-name">${p.merek_kaos}</div>
                        <div class="product-meta">
                            <span class="meta-tag">${p.type_kaos === 'panjang' ? 'Long Sleeve' : 'Short Sleeve'}</span>
                            <span class="meta-tag">${p.size}</span>
                            <span class="meta-tag">${p.warna_kaos}</span>
                        </div>
                        <div class="product-price">Rp ${parseInt(p.harga_jual).toLocaleString()}</div>
                        <div class="product-stock">${inStock ? `Stock: ${stock}` : 'Out of Stock'}</div>
                        <button class="btn-add-cart" onclick="addToCart('${p.id_kaos}')" ${!inStock ? 'disabled' : ''}>
                            ${inStock ? '🛒 Add to Cart' : '❌ Out of Stock'}
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    }

    function setupEventListeners() {
        document.getElementById('searchInput').addEventListener('input', (e) => {
            const keyword = e.target.value.toLowerCase();
            const filtered = products.filter(p => 
                p.merek_kaos.toLowerCase().includes(keyword) ||
                p.warna_kaos.toLowerCase().includes(keyword)
            );
            displayProducts(filtered);
        });

        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                const filter = this.dataset.filter;
                const filtered = filter === 'all' ? products : products.filter(p => p.type_kaos === filter);
                displayProducts(filtered);
            });
        });
    }

    function addToCart(productId) {
        const product = products.find(p => p.id_kaos === productId);
        if (!product) return;

        const existingItem = cart.find(item => item.id === productId);
        
        if (existingItem) {
            existingItem.qty++;
        } else {
            cart.push({
                id: productId,
                name: product.merek_kaos,
                size: product.size,
                color: product.warna_kaos,
                price: parseFloat(product.harga_jual),
                icon: product.type_kaos === 'panjang' ? '🎽' : '👕',
                qty: 1
            });
        }

        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartUI();
        alert('Product added to cart!');
    }

    function updateCartUI() {
        const cartCount = document.getElementById('cartCount');
        const cartItems = document.getElementById('cartItems');
        const cartTotal = document.getElementById('cartTotal');

        const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
        cartCount.textContent = totalItems;

        if (cart.length === 0) {
            cartItems.innerHTML = '<p style="text-align: center; color: #999; padding: 2rem;">Your cart is empty</p>';
            cartTotal.textContent = 'Rp 0';
        } else {
            cartItems.innerHTML = cart.map((item, index) => `
                <div class="cart-item">
                    <div class="cart-item-icon">${item.icon}</div>
                    <div class="cart-item-info">
                        <div style="font-weight: 600;">${item.name}</div>
                        <div style="font-size: 0.85rem; color: #666;">${item.size} | ${item.color}</div>
                        <div style="color: var(--secondary); font-weight: 600;">Rp ${(item.price * item.qty).toLocaleString()}</div>
                        <div style="margin-top: 0.5rem;">
                            <button onclick="updateQty(${index}, -1)" style="padding: 0.25rem 0.75rem; border: none; background: #e0e0e0; border-radius: 6px; cursor: pointer;">-</button>
                            <span style="padding: 0 1rem; font-weight: 600;">${item.qty}</span>
                            <button onclick="updateQty(${index}, 1)" style="padding: 0.25rem 0.75rem; border: none; background: #e0e0e0; border-radius: 6px; cursor: pointer;">+</button>
                            <button onclick="removeItem(${index})" style="margin-left: 1rem; padding: 0.25rem 0.75rem; border: none; background: var(--danger); color: white; border-radius: 6px; cursor: pointer;">Remove</button>
                        </div>
                    </div>
                </div>
            `).join('');

            const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            cartTotal.textContent = 'Rp ' + total.toLocaleString();
        }
    }

    function updateQty(index, change) {
        cart[index].qty += change;
        if (cart[index].qty <= 0) {
            cart.splice(index, 1);
        }
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartUI();
    }

    function removeItem(index) {
        cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartUI();
    }

    function toggleCart() {
        document.getElementById('cartSidebar').classList.toggle('show');
        document.getElementById('cartOverlay').classList.toggle('show');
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
@endsection
@extends('layouts.app')

@section('title', '🛍️ Shop Products - DistroZone')

@section('styles')
<style>
    /* ============================================
       🎨 PRODUCTS PAGE - VERSI LUCU & LENGKAP
       ============================================ */
    
    body {
        background: linear-gradient(135deg, #FFEAEA 0%, #F8F9FA 100%);
    }

    /* Navbar Customer */
    .customer-navbar {
        position: sticky;
        top: 0;
        z-index: 999;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        padding: 1rem 0;
    }

    .navbar-content {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .navbar-logo {
        font-size: 1.8rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        cursor: pointer;
    }

    .navbar-menu {
        display: flex;
        gap: 2rem;
        align-items: center;
        list-style: none;
    }

    .navbar-menu a {
        text-decoration: none;
        color: var(--dark);
        font-weight: 500;
        transition: all 0.3s;
        position: relative;
    }

    .navbar-menu a:hover {
        color: var(--primary);
        transform: translateY(-2px);
    }

    .navbar-menu a.active::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 100%;
        height: 3px;
        background: var(--primary);
        border-radius: 2px;
    }

    /* Floating Cart Button */
    .floating-cart {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        z-index: 998;
        cursor: pointer;
    }

    .cart-button {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        box-shadow: 0 8px 30px rgba(158, 202, 214, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        position: relative;
        transition: all 0.3s;
        animation: cartBounce 2s ease-in-out infinite;
    }

    @keyframes cartBounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    .cart-button:hover {
        transform: scale(1.1) translateY(-5px);
        box-shadow: 0 12px 40px rgba(158, 202, 214, 0.7);
    }

    .cart-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: var(--danger);
        color: white;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 700;
        border: 3px solid white;
        animation: pulse 2s ease-in-out infinite;
    }

    /* Products Container */
    .products-container {
        max-width: 1400px;
        margin: 2rem auto;
        padding: 0 2rem;
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 2rem;
    }

    /* Filters Sidebar */
    .filters-sidebar {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        height: fit-content;
        position: sticky;
        top: 100px;
    }

    .filter-section {
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid #f0f0f0;
    }

    .filter-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }

    .filter-title {
        font-weight: 700;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1.1rem;
    }

    .filter-option {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 0.5rem;
    }

    .filter-option:hover {
        background: var(--light);
    }

    .filter-option input[type="checkbox"],
    .filter-option input[type="radio"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: var(--primary);
    }

    .filter-option label {
        cursor: pointer;
        flex: 1;
        font-size: 0.95rem;
    }

    .clear-filters {
        width: 100%;
        margin-top: 1rem;
        background: var(--light);
        color: var(--dark);
        border: 2px solid var(--accent);
    }

    .clear-filters:hover {
        background: var(--accent);
    }

    /* Main Content */
    .products-main {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    /* Search & Sort Bar */
    .search-sort-bar {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 1rem;
    }

    .search-box {
        position: relative;
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.2rem;
        color: #999;
    }

    .search-input {
        width: 100%;
        padding: 0.875rem 1rem 0.875rem 3rem;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s;
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(158, 202, 214, 0.1);
    }

    .sort-dropdown {
        padding: 0.875rem 1rem;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        font-size: 1rem;
        cursor: pointer;
        background: white;
        transition: all 0.3s;
        min-width: 200px;
    }

    .sort-dropdown:focus {
        outline: none;
        border-color: var(--primary);
    }

    /* Products Grid */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 1.5rem;
    }

    /* Product Card - VERSI LUCU */
    .product-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        transition: all 0.3s;
        cursor: pointer;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-10px) rotate(2deg);
        box-shadow: 0 12px 40px rgba(0,0,0,0.15);
    }

    .product-image-container {
        position: relative;
        width: 100%;
        padding-top: 100%;
        background: linear-gradient(135deg, var(--light), #F8F9FA);
        overflow: hidden;
    }

    .product-image {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 6rem;
        transition: all 0.3s;
    }

    .product-card:hover .product-image {
        transform: translate(-50%, -50%) scale(1.2) rotate(10deg);
    }

    .product-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        padding: 0.4rem 0.8rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        z-index: 2;
    }

    .badge-new {
        background: var(--success);
        color: white;
    }

    .badge-sale {
        background: var(--danger);
        color: white;
    }

    .badge-hot {
        background: var(--warning);
        color: white;
        animation: pulse 1.5s ease-in-out infinite;
    }

    .stock-indicator {
        position: absolute;
        top: 10px;
        right: 10px;
        padding: 0.4rem 0.8rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        background: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        z-index: 2;
    }

    .stock-low {
        color: var(--danger);
    }

    .stock-ok {
        color: var(--success);
    }

    .product-info {
        padding: 1.2rem;
    }

    .product-brand {
        font-size: 0.85rem;
        color: #999;
        margin-bottom: 0.3rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .product-name {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: var(--dark);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-specs {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }

    .spec-tag {
        padding: 0.25rem 0.75rem;
        background: var(--light);
        border-radius: 50px;
        font-size: 0.8rem;
        color: var(--dark);
        font-weight: 600;
    }

    .product-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .product-price {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--primary);
    }

    .add-to-cart-btn {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        border: none;
        padding: 0.6rem 1rem;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 700;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
    }

    .add-to-cart-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 20px rgba(158, 202, 214, 0.4);
    }

    /* Loading Skeleton - CUTE VERSION */
    .skeleton-card {
        background: white;
        border-radius: 20px;
        padding: 1rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    }

    .skeleton-image {
        width: 100%;
        padding-top: 100%;
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite;
        border-radius: 12px;
        margin-bottom: 1rem;
    }

    .skeleton-line {
        height: 20px;
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite;
        border-radius: 8px;
        margin-bottom: 0.5rem;
    }

    .skeleton-line.short {
        width: 60%;
    }

    /* Empty State - CUTE */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    }

    .empty-emoji {
        font-size: 6rem;
        margin-bottom: 1rem;
        animation: float 3s ease-in-out infinite;
    }

    .empty-title {
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        color: var(--dark);
    }

    .empty-text {
        color: #999;
        font-size: 1.1rem;
    }

    /* Quick View Modal */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .modal-overlay.show {
        display: flex;
        animation: fadeIn 0.3s ease;
    }

    .quick-view-modal {
        background: white;
        border-radius: 30px;
        max-width: 900px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        animation: slideUp 0.3s ease;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 2rem;
        border-bottom: 2px solid #f0f0f0;
    }

    .modal-close {
        background: var(--light);
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 1.5rem;
        transition: all 0.3s;
    }

    .modal-close:hover {
        background: var(--danger);
        color: white;
        transform: rotate(90deg);
    }

    .modal-body {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        padding: 2rem;
    }

    .modal-product-image {
        text-align: center;
        font-size: 12rem;
        padding: 2rem;
        background: linear-gradient(135deg, var(--light), #F8F9FA);
        border-radius: 20px;
    }

    .modal-product-details h2 {
        font-size: 2rem;
        margin-bottom: 1rem;
    }

    .modal-product-brand {
        font-size: 1rem;
        color: #999;
        text-transform: uppercase;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .modal-product-price {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--primary);
        margin-bottom: 1.5rem;
    }

    .modal-product-desc {
        line-height: 1.8;
        color: #666;
        margin-bottom: 1.5rem;
    }

    .modal-specs {
        background: var(--light);
        padding: 1.5rem;
        border-radius: 15px;
        margin-bottom: 1.5rem;
    }

    .spec-row {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        border-bottom: 1px solid #ddd;
    }

    .spec-row:last-child {
        border-bottom: none;
    }

    .spec-label {
        font-weight: 600;
        color: var(--dark);
    }

    .spec-value {
        color: #666;
    }

    .qty-selector {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .qty-btn {
        width: 40px;
        height: 40px;
        border: 2px solid var(--primary);
        background: white;
        border-radius: 10px;
        cursor: pointer;
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--primary);
        transition: all 0.3s;
    }

    .qty-btn:hover {
        background: var(--primary);
        color: white;
    }

    .qty-input {
        width: 80px;
        text-align: center;
        font-size: 1.5rem;
        font-weight: 700;
        padding: 0.5rem;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
    }

    .add-to-cart-modal {
        width: 100%;
        padding: 1rem 2rem;
        font-size: 1.2rem;
    }

    /* Pagination */
    .pagination {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 2rem;
        flex-wrap: wrap;
    }

    .page-btn {
        padding: 0.75rem 1rem;
        border: 2px solid var(--primary);
        background: white;
        color: var(--primary);
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }

    .page-btn:hover:not(:disabled) {
        background: var(--primary);
        color: white;
        transform: translateY(-2px);
    }

    .page-btn.active {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
    }

    .page-btn:disabled {
        opacity: 0.3;
        cursor: not-allowed;
    }

    /* Confetti Animation */
    @keyframes confetti {
        0% {
            transform: translateY(0) rotate(0deg);
            opacity: 1;
        }
        100% {
            transform: translateY(-200px) rotate(360deg);
            opacity: 0;
        }
    }

    .confetti {
        position: fixed;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        animation: confetti 1s ease-out forwards;
        pointer-events: none;
        z-index: 9999;
    }

    /* Toast Notification */
    .toast {
        position: fixed;
        bottom: 2rem;
        left: 50%;
        transform: translateX(-50%);
        background: white;
        padding: 1rem 2rem;
        border-radius: 15px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.2);
        display: flex;
        align-items: center;
        gap: 1rem;
        z-index: 9998;
        animation: slideUp 0.3s ease;
        max-width: 400px;
    }

    .toast.success {
        border-left: 5px solid var(--success);
    }

    .toast.error {
        border-left: 5px solid var(--danger);
    }

    .toast-emoji {
        font-size: 2rem;
    }

    .toast-text {
        font-weight: 600;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .products-container {
            grid-template-columns: 1fr;
        }
        
        .filters-sidebar {
            position: relative;
            top: 0;
        }

        .modal-body {
            grid-template-columns: 1fr;
        }

        .modal-product-image {
            font-size: 8rem;
        }
    }

    @media (max-width: 768px) {
        .products-grid {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        }

        .search-sort-bar {
            grid-template-columns: 1fr;
        }

        .floating-cart {
            bottom: 1rem;
            right: 1rem;
        }

        .cart-button {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
        }
    }
</style>
@endsection

@section('content')
<!-- Customer Navbar -->
<nav class="customer-navbar">
    <div class="navbar-content">
        <div class="navbar-logo">🛍️ DistroZone</div>
        <ul class="navbar-menu">
            <li><a href="{{ route('customer.index') }}">🏠 Home</a></li>
            <li><a href="{{ route('customer.products') }}" class="active">👕 Products</a></li>
            <li><a href="{{ route('customer.orders') }}">📦 Orders</a></li>
            <li><a href="{{ route('customer.profile') }}">👤 Profile</a></li>
            <li>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                        🚪 Logout
                    </a>
                </form>
            </li>
        </ul>
    </div>
</nav>

<!-- Floating Cart Button -->
<div class="floating-cart" onclick="window.location.href='{{ route('customer.cart') }}'">
    <div class="cart-button">
        🛒
        <span class="cart-badge" id="cartBadge">0</span>
    </div>
</div>

<!-- Main Products Container -->
<div class="products-container">
    <!-- Filters Sidebar -->
    <aside class="filters-sidebar">
        <div class="filter-section">
            <div class="filter-title">🔍 Search</div>
            <input type="text" 
                   id="searchFilter" 
                   class="search-input" 
                   placeholder="Cari kaos..."
                   style="padding-left: 1rem;">
        </div>

        <div class="filter-section">
            <div class="filter-title">🏷️ Brand</div>
            <div id="brandFilters"></div>
        </div>

        <div class="filter-section">
            <div class="filter-title">📏 Size</div>
            <div id="sizeFilters">
                <div class="filter-option">
                    <input type="checkbox" id="size-xs" value="XS">
                    <label for="size-xs">XS</label>
                </div>
                <div class="filter-option">
                    <input type="checkbox" id="size-s" value="S">
                    <label for="size-s">S</label>
                </div>
                <div class="filter-option">
                    <input type="checkbox" id="size-m" value="M">
                    <label for="size-m">M</label>
                </div>
                <div class="filter-option">
                    <input type="checkbox" id="size-l" value="L">
                    <label for="size-l">L</label>
                </div>
                <div class="filter-option">
                    <input type="checkbox" id="size-xl" value="XL">
                    <label for="size-xl">XL</label>
                </div>
                <div class="filter-option">
                    <input type="checkbox" id="size-2xl" value="2XL">
                    <label for="size-2xl">2XL</label>
                </div>
                <div class="filter-option">
                    <input type="checkbox" id="size-3xl" value="3XL">
                    <label for="size-3xl">3XL</label>
                </div>
            </div>
        </div>

        <div class="filter-section">
            <div class="filter-title">👔 Type</div>
            <div>
                <div class="filter-option">
                    <input type="radio" name="type" id="type-all" value="" checked>
                    <label for="type-all">Semua</label>
                </div>
                <div class="filter-option">
                    <input type="radio" name="type" id="type-pendek" value="pendek">
                    <label for="type-pendek">Lengan Pendek</label>
                </div>
                <div class="filter-option">
                    <input type="radio" name="type" id="type-panjang" value="panjang">
                    <label for="type-panjang">Lengan Panjang</label>
                </div>
            </div>
        </div>

        <button class="btn clear-filters" onclick="clearFilters()">
            🔄 Clear Filters
        </button>
    </aside>

    <!-- Main Content -->
    <main class="products-main">
        <!-- Search & Sort Bar -->
        <div class="search-sort-bar">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" 
                       id="mainSearch" 
                       class="search-input" 
                       placeholder="Cari kaos impianmu...">
            </div>
            <select id="sortSelect" class="sort-dropdown">
                <option value="newest">🆕 Terbaru</option>
                <option value="price-low">💰 Harga Terendah</option>
                <option value="price-high">💎 Harga Tertinggi</option>
                <option value="name-az">🔤 Nama A-Z</option>
                <option value="name-za">🔤 Nama Z-A</option>
            </select>
        </div>

        <!-- Products Grid -->
        <div id="productsGrid" class="products-grid">
            <!-- Loading skeleton will be here -->
        </div>

        <!-- Pagination -->
        <div id="pagination" class="pagination"></div>
    </main>
</div>

<!-- Quick View Modal -->
<div id="quickViewModal" class="modal-overlay">
    <div class="quick-view-modal">
        <div class="modal-header">
            <h3>✨ Quick View</h3>
            <button class="modal-close" onclick="closeQuickView()">✕</button>
        </div>
        <div class="modal-body" id="modalContent">
            <!-- Content will be loaded dynamically -->
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Global state
    let products = [];
    let filteredProducts = [];
    let currentPage = 1;
    const itemsPerPage = 12;
    let cart = [];

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        loadCart();
        loadProducts();
        setupEventListeners();
    });

    // Setup event listeners
    function setupEventListeners() {
        // Main search
        let searchTimeout;
        document.getElementById('mainSearch').addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                applyFilters();
            }, 300);
        });

        // Sidebar search
        document.getElementById('searchFilter').addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                applyFilters();
            }, 300);
        });

        // Sort
        document.getElementById('sortSelect').addEventListener('change', function() {
            sortProducts();
        });

        // Filter checkboxes
        document.querySelectorAll('.filter-option input').forEach(input => {
            input.addEventListener('change', () => {
                applyFilters();
            });
        });
    }

    // Load products from API
    async function loadProducts() {
        showLoading();
        
        try {
            const response = await fetch(`${window.API_BASE_URL}/customer/produk`, {
                headers: {
                    'Authorization': `Bearer ${getToken()}`,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            
            if (data.success) {
                products = data.data || [];
                filteredProducts = [...products];
                
                // Extract unique brands for filter
                const brands = [...new Set(products.map(p => p.merek_kaos))];
                renderBrandFilters(brands);
                
                sortProducts();
                renderProducts();
            } else {
                showError('Failed to load products');
            }
        } catch (error) {
            console.error('Error:', error);
            showError('Connection error. Please try again.');
        }
    }

    // Render brand filters
    function renderBrandFilters(brands) {
        const container = document.getElementById('brandFilters');
        container.innerHTML = brands.map(brand => `
            <div class="filter-option">
                <input type="checkbox" id="brand-${brand}" value="${brand}">
                <label for="brand-${brand}">${brand}</label>
            </div>
        `).join('');
        
        // Add event listeners
        container.querySelectorAll('input').forEach(input => {
            input.addEventListener('change', () => applyFilters());
        });
    }

    // Apply filters
    function applyFilters() {
        const searchTerm = document.getElementById('mainSearch').value.toLowerCase() || 
                          document.getElementById('searchFilter').value.toLowerCase();
        
        const selectedBrands = Array.from(document.querySelectorAll('#brandFilters input:checked'))
            .map(cb => cb.value);
        
        const selectedSizes = Array.from(document.querySelectorAll('#sizeFilters input:checked'))
            .map(cb => cb.value);
        
        const selectedType = document.querySelector('input[name="type"]:checked')?.value;

        filteredProducts = products.filter(product => {
            // Search filter
            const matchSearch = !searchTerm || 
                product.merek_kaos.toLowerCase().includes(searchTerm) ||
                product.warna_kaos.toLowerCase().includes(searchTerm);
            
            // Brand filter
            const matchBrand = selectedBrands.length === 0 || 
                selectedBrands.includes(product.merek_kaos);
            
            // Size filter
            const matchSize = selectedSizes.length === 0 || 
                selectedSizes.includes(product.size);
            
            // Type filter
            const matchType = !selectedType || 
                product.type_kaos === selectedType;
            
            return matchSearch && matchBrand && matchSize && matchType;
        });

        currentPage = 1;
        renderProducts();
    }

    // Sort products
    function sortProducts() {
        const sortValue = document.getElementById('sortSelect').value;
        
        filteredProducts.sort((a, b) => {
            switch(sortValue) {
                case 'price-low':
                    return parseFloat(a.harga_jual) - parseFloat(b.harga_jual);
                case 'price-high':
                    return parseFloat(b.harga_jual) - parseFloat(a.harga_jual);
                case 'name-az':
                    return a.merek_kaos.localeCompare(b.merek_kaos);
                case 'name-za':
                    return b.merek_kaos.localeCompare(a.merek_kaos);
                case 'newest':
                default:
                    return 0;
            }
        });
        
        renderProducts();
    }

    // Render products
    function renderProducts() {
        const grid = document.getElementById('productsGrid');
        
        if (filteredProducts.length === 0) {
            grid.innerHTML = `
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <div class="empty-emoji">😢</div>
                    <div class="empty-title">Produk Tidak Ditemukan</div>
                    <div class="empty-text">Coba ubah filter atau kata kunci pencarian</div>
                </div>
            `;
            document.getElementById('pagination').innerHTML = '';
            return;
        }

        // Pagination
        const start = (currentPage - 1) * itemsPerPage;
        const end = start + itemsPerPage;
        const pageProducts = filteredProducts.slice(start, end);

        grid.innerHTML = pageProducts.map(product => {
            const stok = product.stok?.[0] || { qty_tersedia: 0 };
            const isLowStock = stok.qty_tersedia < 5;
            
            return `
                <div class="product-card" onclick="showQuickView('${product.id_kaos}')">
                    <div class="product-image-container">
                        ${isLowStock ? '<span class="product-badge badge-hot">🔥 HOT</span>' : ''}
                        ${stok.qty_tersedia > 0 ? `
                            <span class="stock-indicator ${isLowStock ? 'stock-low' : 'stock-ok'}">
                                📦 ${stok.qty_tersedia} left
                            </span>
                        ` : '<span class="stock-indicator stock-low">❌ Out of Stock</span>'}
                        <div class="product-image">👕</div>
                    </div>
                    <div class="product-info">
                        <div class="product-brand">${product.merek_kaos}</div>
                        <div class="product-name">${product.merek_kaos} ${product.warna_kaos}</div>
                        <div class="product-specs">
                            <span class="spec-tag">${product.size}</span>
                            <span class="spec-tag">${product.type_kaos === 'panjang' ? '📏 Long' : '✂️ Short'}</span>
                            <span class="spec-tag">🎨 ${product.warna_kaos}</span>
                        </div>
                        <div class="product-footer">
                            <div class="product-price">Rp ${formatPrice(product.harga_jual)}</div>
                            <button class="add-to-cart-btn" 
                                    onclick="event.stopPropagation(); addToCart('${product.id_kaos}')"
                                    ${stok.qty_tersedia === 0 ? 'disabled' : ''}>
                                🛒 Add
                            </button>
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        renderPagination();
    }

    // Render pagination
    function renderPagination() {
        const totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
        const paginationContainer = document.getElementById('pagination');
        
        if (totalPages <= 1) {
            paginationContainer.innerHTML = '';
            return;
        }

        let html = '';
        
        // Previous button
        html += `
            <button class="page-btn" 
                    onclick="changePage(${currentPage - 1})"
                    ${currentPage === 1 ? 'disabled' : ''}>
                ⬅️ Prev
            </button>
        `;

        // Page numbers
        for (let i = 1; i <= totalPages; i++) {
            if (i === 1 || i === totalPages || (i >= currentPage - 2 && i <= currentPage + 2)) {
                html += `
                    <button class="page-btn ${i === currentPage ? 'active' : ''}" 
                            onclick="changePage(${i})">
                        ${i}
                    </button>
                `;
            } else if (i === currentPage - 3 || i === currentPage + 3) {
                html += '<span style="padding: 0 0.5rem;">...</span>';
            }
        }

        // Next button
        html += `
            <button class="page-btn" 
                    onclick="changePage(${currentPage + 1})"
                    ${currentPage === totalPages ? 'disabled' : ''}>
                Next ➡️
            </button>
        `;

        paginationContainer.innerHTML = html;
    }

    // Change page
    function changePage(page) {
        currentPage = page;
        renderProducts();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Show quick view modal
    async function showQuickView(productId) {
        const modal = document.getElementById('quickViewModal');
        const content = document.getElementById('modalContent');
        
        modal.classList.add('show');
        content.innerHTML = '<div style="text-align: center; padding: 3rem;"><div class="spinner"></div></div>';
        
        try {
            const response = await fetch(`${window.API_BASE_URL}/customer/produk/${productId}`, {
                headers: {
                    'Authorization': `Bearer ${getToken()}`,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            
            if (data.success) {
                const product = data.data;
                const stok = product.stok?.[0] || { qty_tersedia: 0 };
                
                content.innerHTML = `
                    <div class="modal-product-image">👕</div>
                    <div class="modal-product-details">
                        <div class="modal-product-brand">${product.merek_kaos}</div>
                        <h2>${product.merek_kaos} ${product.warna_kaos}</h2>
                        <div class="modal-product-price">Rp ${formatPrice(product.harga_jual)}</div>
                        <div class="modal-product-desc">
                            ${product.deskripsi || 'Premium quality distro t-shirt dengan bahan cotton yang nyaman dan berkualitas tinggi.'}
                        </div>
                        <div class="modal-specs">
                            <div class="spec-row">
                                <span class="spec-label">📏 Size</span>
                                <span class="spec-value">${product.size}</span>
                            </div>
                            <div class="spec-row">
                                <span class="spec-label">👔 Type</span>
                                <span class="spec-value">${product.type_kaos === 'panjang' ? 'Lengan Panjang' : 'Lengan Pendek'}</span>
                            </div>
                            <div class="spec-row">
                                <span class="spec-label">🎨 Warna</span>
                                <span class="spec-value">${product.warna_kaos}</span>
                            </div>
                            <div class="spec-row">
                                <span class="spec-label">📦 Stok</span>
                                <span class="spec-value">${stok.qty_tersedia} pcs tersedia</span>
                            </div>
                        </div>
                        <div class="qty-selector">
                            <button class="qty-btn" onclick="decrementQty()">-</button>
                            <input type="number" id="modalQty" class="qty-input" value="1" min="1" max="${stok.qty_tersedia}">
                            <button class="qty-btn" onclick="incrementQty(${stok.qty_tersedia})">+</button>
                        </div>
                        <button class="btn btn-primary add-to-cart-modal" 
                                onclick="addToCartFromModal('${product.id_kaos}')"
                                ${stok.qty_tersedia === 0 ? 'disabled' : ''}>
                            🛒 Add to Cart
                        </button>
                    </div>
                `;
            }
        } catch (error) {
            content.innerHTML = '<div style="text-align: center; padding: 3rem; color: var(--danger);">Failed to load product details</div>';
        }
    }

    // Close quick view
    function closeQuickView() {
        document.getElementById('quickViewModal').classList.remove('show');
    }

    // Quantity controls
    function decrementQty() {
        const input = document.getElementById('modalQty');
        if (input.value > 1) {
            input.value = parseInt(input.value) - 1;
        }
    }

    function incrementQty(max) {
        const input = document.getElementById('modalQty');
        if (parseInt(input.value) < max) {
            input.value = parseInt(input.value) + 1;
        }
    }

    // Add to cart
    async function addToCart(productId) {
        const product = products.find(p => p.id_kaos === productId);
        if (!product) return;

        const cartData = {
            id_kaos: product.id_kaos,
            merek_kaos: product.merek_kaos,
            warna_kaos: product.warna_kaos,
            size: product.size,
            harga_jual: product.harga_jual,
            qty: 1,
            foto_kaos: product.foto_kaos
        };

        try {
            const response = await fetch(`${window.APP_URL}/customer/cart/add`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(cartData)
            });

            const data = await response.json();
            
            if (data.success) {
                updateCartBadge(data.cart_count);
                showConfetti(event);
                showToast('🎉 ' + data.message, 'success');
            }
        } catch (error) {
            showToast('❌ Failed to add to cart', 'error');
        }
    }

    // Add to cart from modal
    async function addToCartFromModal(productId) {
        const qty = parseInt(document.getElementById('modalQty').value);
        const product = products.find(p => p.id_kaos === productId);
        if (!product) return;

        const cartData = {
            id_kaos: product.id_kaos,
            merek_kaos: product.merek_kaos,
            warna_kaos: product.warna_kaos,
            size: product.size,
            harga_jual: product.harga_jual,
            qty: qty,
            foto_kaos: product.foto_kaos
        };

        try {
            const response = await fetch(`${window.APP_URL}/customer/cart/add`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(cartData)
            });

            const data = await response.json();
            
            if (data.success) {
                updateCartBadge(data.cart_count);
                closeQuickView();
                showConfetti(event);
                showToast('🎉 ' + data.message, 'success');
            }
        } catch (error) {
            showToast('❌ Failed to add to cart', 'error');
        }
    }

    // Load cart count
    async function loadCart() {
        try {
            const response = await fetch(`${window.APP_URL}/customer/cart/get`, {
                headers: {
                    'X-CSRF-TOKEN': window.csrfToken,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            if (data.success) {
                updateCartBadge(data.cart_count);
            }
        } catch (error) {
            console.error('Failed to load cart:', error);
        }
    }

    // Update cart badge
    function updateCartBadge(count) {
        document.getElementById('cartBadge').textContent = count;
    }

    // Show confetti
    function showConfetti(event) {
        const colors = ['var(--primary)', 'var(--secondary)', 'var(--accent)', 'var(--success)', 'var(--warning)'];
        const x = event?.clientX || window.innerWidth / 2;
        const y = event?.clientY || window.innerHeight / 2;

        for (let i = 0; i < 20; i++) {
            const confetti = document.createElement('div');
            confetti.className = 'confetti';
            confetti.style.left = x + 'px';
            confetti.style.top = y + 'px';
            confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
            confetti.style.setProperty('--tx', (Math.random() - 0.5) * 200 + 'px');
            document.body.appendChild(confetti);

            setTimeout(() => confetti.remove(), 1000);
        }
    }

    // Show toast notification
    function showToast(message, type = 'success') {
        const emoji = type === 'success' ? '✅' : '❌';
        
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.innerHTML = `
            <div class="toast-emoji">${emoji}</div>
            <div class="toast-text">${message}</div>
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.animation = 'fadeOut 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    // Show loading skeleton
    function showLoading() {
        const grid = document.getElementById('productsGrid');
        grid.innerHTML = Array(12).fill(0).map(() => `
            <div class="skeleton-card">
                <div class="skeleton-image"></div>
                <div class="skeleton-line"></div>
                <div class="skeleton-line short"></div>
            </div>
        `).join('');
    }

    // Show error
    function showError(message) {
        const grid = document.getElementById('productsGrid');
        grid.innerHTML = `
            <div class="empty-state" style="grid-column: 1 / -1;">
                <div class="empty-emoji">😭</div>
                <div class="empty-title">Oops! Something went wrong</div>
                <div class="empty-text">${message}</div>
                <button class="btn btn-primary" onclick="loadProducts()" style="margin-top: 1rem;">
                    🔄 Try Again
                </button>
            </div>
        `;
    }

    // Clear filters
    function clearFilters() {
        document.getElementById('mainSearch').value = '';
        document.getElementById('searchFilter').value = '';
        document.querySelectorAll('.filter-option input[type="checkbox"]').forEach(cb => cb.checked = false);
        document.getElementById('type-all').checked = true;
        document.getElementById('sortSelect').value = 'newest';
@extends('layouts.app')

@section('title', 'Product Management - DistroZone')

@section('styles')
<style>
    body {
        background: #F8F9FA;
    }

    .admin-container {
        display: grid;
        grid-template-columns: 250px 1fr;
        min-height: 100vh;
    }

    .sidebar {
        background: linear-gradient(180deg, var(--secondary), var(--dark));
        color: white;
        padding: 2rem 0;
        position: fixed;
        width: 250px;
        height: 100vh;
        overflow-y: auto;
    }

    .sidebar-logo {
        padding: 0 1.5rem;
        margin-bottom: 2rem;
        font-size: 1.5rem;
        font-weight: 800;
    }

    .sidebar-menu {
        list-style: none;
    }

    .sidebar-menu a {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 1.5rem;
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        transition: all 0.3s;
    }

    .sidebar-menu a:hover,
    .sidebar-menu a.active {
        background: rgba(255,255,255,0.1);
        color: white;
        border-left: 4px solid var(--primary);
    }

    .main-content {
        margin-left: 250px;
        padding: 2rem;
    }

    .page-header {
        background: white;
        padding: 1.5rem 2rem;
        border-radius: 20px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .page-title h1 {
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 0.25rem;
    }

    .toolbar {
        background: white;
        padding: 1.5rem;
        border-radius: 20px;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .search-box {
        flex: 1;
        min-width: 300px;
        position: relative;
    }

    .search-input {
        width: 100%;
        padding: 0.875rem 1rem 0.875rem 3rem;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        font-size: 1rem;
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary);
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
        padding: 0.875rem 1.25rem;
        border: 2px solid #e0e0e0;
        background: white;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 500;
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
        gap: 1.5rem;
    }

    .product-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        transition: all 0.3s;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }

    .product-image {
        background: linear-gradient(135deg, var(--light), var(--accent));
        padding: 2rem;
        text-align: center;
        font-size: 4rem;
        position: relative;
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        padding: 0.4rem 1rem;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .badge-active {
        background: #D1FAE5;
        color: #065F46;
    }

    .badge-inactive {
        background: #FEE2E2;
        color: #991B1B;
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
        margin-bottom: 0.5rem;
    }

    .product-stock {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
        padding: 0.75rem;
        background: #F8F9FA;
        border-radius: 10px;
    }

    .product-actions {
        display: flex;
        gap: 0.5rem;
    }

    .btn-action {
        flex: 1;
        padding: 0.75rem;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-edit {
        background: var(--primary);
        color: white;
    }

    .btn-delete {
        background: var(--danger);
        color: white;
    }

    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .modal.show {
        display: flex;
    }

    .modal-content {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        max-width: 600px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }

    .form-grid {
        display: grid;
        gap: 1rem;
        grid-template-columns: 1fr 1fr;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    @media (max-width: 1024px) {
        .admin-container {
            grid-template-columns: 1fr;
        }
        .sidebar {
            position: relative;
            width: 100%;
            height: auto;
        }
        .main-content {
            margin-left: 0;
        }
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="admin-container">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">🛍️ DistroZone</div>
        <ul class="sidebar-menu">
            <li><a href="{{ route('admin.dashboard') }}"><span>📊</span> Dashboard</a></li>
            <li><a href="{{ route('admin.products') }}" class="active"><span>👕</span> Products</a></li>
            <li><a href="{{ route('admin.karyawan') }}"><span>👥</span> Employees</a></li>
            <li><a href="{{ route('admin.laporan') }}"><span>📈</span> Reports</a></li>
            <li><a href="{{ route('admin.settings') }}"><span>⚙️</span> Settings</a></li>
            <li><a href="#" onclick="logout()"><span>🚪</span> Logout</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="page-header">
            <div class="page-title">
                <h1>Product Management</h1>
                <p style="color: #666;">Manage your product inventory</p>
            </div>
            <button class="btn btn-primary" onclick="showAddModal()">
                ➕ Add Product
            </button>
        </div>

        <div class="toolbar">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" class="search-input" placeholder="Search products..." id="searchInput">
            </div>
            <div class="filter-group">
                <button class="filter-btn active" data-filter="all">All</button>
                <button class="filter-btn" data-filter="aktif">Active</button>
                <button class="filter-btn" data-filter="nonaktif">Inactive</button>
            </div>
        </div>

        <div class="products-grid" id="productsGrid">
            <p style="text-align: center; color: #999; grid-column: 1/-1;">Loading products...</p>
        </div>
    </main>
</div>

<!-- Add/Edit Product Modal -->
<div class="modal" id="productModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Add New Product</h3>
            <button onclick="closeModal()" style="border: none; background: none; font-size: 2rem; cursor: pointer;">×</button>
        </div>
        <form id="productForm">
            <div class="form-grid">
                <div class="form-group full">
                    <label class="form-label">Brand</label>
                    <input type="text" name="merek_kaos" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Type</label>
                    <select name="type_kaos" class="form-control" required>
                        <option value="pendek">Lengan Pendek</option>
                        <option value="panjang">Lengan Panjang</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Size</label>
                    <select name="size" class="form-control" required>
                        <option value="XS">XS</option>
                        <option value="S">S</option>
                        <option value="M">M</option>
                        <option value="L">L</option>
                        <option value="XL">XL</option>
                        <option value="2XL">2XL</option>
                        <option value="3XL">3XL</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Color</label>
                    <input type="text" name="warna_kaos" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Selling Price</label>
                    <input type="number" name="harga_jual" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Cost Price</label>
                    <input type="number" name="harga_pokok" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>
                <div class="form-group full">
                    <label class="form-label">Description</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <input type="hidden" name="id_kaos" id="editProductId">
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                <span id="btnSubmitText">Add Product</span>
            </button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const token = localStorage.getItem('token');
    let products = [];
    let isEditMode = false;

    if (!token) {
        window.location.href = '{{ route("login") }}';
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadProducts();
        setupEventListeners();
    });

    async function loadProducts() {
        try {
            const response = await fetch(window.API_BASE_URL + '/kaos', {
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                }
            });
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
            const isActive = p.status === 'aktif';
            return `
                <div class="product-card">
                    <div class="product-image">
                        <span class="product-badge ${isActive ? 'badge-active' : 'badge-inactive'}">
                            ${isActive ? 'Active' : 'Inactive'}
                        </span>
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
                        <div class="product-stock">
                            <span>Stock:</span>
                            <strong style="color: ${stock > 10 ? 'var(--success)' : 'var(--danger)'}">${stock} pcs</strong>
                        </div>
                        <div class="product-actions">
                            <button class="btn-action btn-edit" onclick='editProduct(${JSON.stringify(p)})'>
                                ✏️ Edit
                            </button>
                            <button class="btn-action btn-delete" onclick="deleteProduct('${p.id_kaos}')">
                                🗑️ Delete
                            </button>
                        </div>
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
                const filtered = filter === 'all' ? products : products.filter(p => p.status === filter);
                displayProducts(filtered);
            });
        });

        document.getElementById('productForm').addEventListener('submit', handleSubmit);
    }

    function showAddModal() {
        isEditMode = false;
        document.getElementById('modalTitle').textContent = 'Add New Product';
        document.getElementById('btnSubmitText').textContent = 'Add Product';
        document.getElementById('productForm').reset();
        document.getElementById('productModal').classList.add('show');
    }

    function editProduct(product) {
        isEditMode = true;
        document.getElementById('modalTitle').textContent = 'Edit Product';
        document.getElementById('btnSubmitText').textContent = 'Update Product';
        
        const form = document.getElementById('productForm');
        form.merek_kaos.value = product.merek_kaos;
        form.type_kaos.value = product.type_kaos;
        form.size.value = product.size;
        form.warna_kaos.value = product.warna_kaos;
        form.harga_jual.value = product.harga_jual;
        form.harga_pokok.value = product.harga_pokok;
        form.stok.value = product.stok?.qty_tersedia || 0;
        form.deskripsi.value = product.deskripsi || '';
        document.getElementById('editProductId').value = product.id_kaos;
        
        document.getElementById('productModal').classList.add('show');
    }

    async function handleSubmit(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        const data = Object.fromEntries(formData);
        
        try {
            let url = window.API_BASE_URL + '/kaos';
            let method = 'POST';
            
            if (isEditMode) {
                url += '/' + data.id_kaos;
                method = 'PUT';
            }

            const response = await fetch(url, {
                method: method,
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();
            
            if (result.success) {
                alert(isEditMode ? 'Product updated!' : 'Product added!');
                closeModal();
                loadProducts();
            } else {
                alert('Error: ' + result.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Failed to save product');
        }
    }

    async function deleteProduct(id) {
        if (!confirm('Are you sure you want to delete this product?')) return;
        
        try {
            const response = await fetch(window.API_BASE_URL + '/kaos/' + id, {
                method: 'DELETE',
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();
            
            if (result.success) {
                alert('Product deleted!');
                loadProducts();
            } else {
                alert('Error: ' + result.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Failed to delete product');
        }
    }

    function closeModal() {
        document.getElementById('productModal').classList.remove('show');
    }

    function logout() {
        if (confirm('Yakin ingin logout?')) {
            localStorage.clear();
            window.location.href = '{{ route("login") }}';
        }
    }
</script>
@endsection
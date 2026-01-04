@extends('layouts.app')

@section('title', 'Kasir POS - DistroZone')

@section('styles')
<style>
    body {
        background: #F8F9FA;
        overflow: hidden;
    }

    .topbar {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        padding: 1rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .topbar-left {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .logo {
        font-size: 1.5rem;
        font-weight: 800;
    }

    .store-status {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255,255,255,0.2);
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.9rem;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        background: var(--success);
        border-radius: 50%;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .btn-logout {
        background: rgba(255,255,255,0.2);
        border: none;
        padding: 0.6rem 1.2rem;
        border-radius: 8px;
        color: white;
        cursor: pointer;
        font-weight: 600;
    }

    .container-pos {
        display: grid;
        grid-template-columns: 1fr 450px;
        gap: 1.5rem;
        padding: 1.5rem;
        height: calc(100vh - 80px);
        max-width: 1600px;
        margin: 0 auto;
    }

    .products-section, .cart-section {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .search-bar {
        position: relative;
        margin-bottom: 1.5rem;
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

    .categories {
        display: flex;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
        overflow-x: auto;
    }

    .category-btn {
        padding: 0.6rem 1.2rem;
        border: 2px solid #e0e0e0;
        background: white;
        border-radius: 10px;
        cursor: pointer;
        white-space: nowrap;
        font-weight: 500;
        transition: all 0.3s;
    }

    .category-btn.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 1rem;
        overflow-y: auto;
        flex: 1;
    }

    .products-grid::-webkit-scrollbar {
        width: 6px;
    }

    .products-grid::-webkit-scrollbar-thumb {
        background: var(--primary);
        border-radius: 10px;
    }

    .product-card {
        background: white;
        border: 2px solid #f0f0f0;
        border-radius: 15px;
        padding: 1rem;
        cursor: pointer;
        transition: all 0.3s;
        text-align: center;
    }

    .product-card:hover {
        border-color: var(--primary);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(158, 202, 214, 0.2);
    }

    .product-icon {
        font-size: 3rem;
        margin-bottom: 0.5rem;
    }

    .product-name {
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
    }

    .product-size {
        font-size: 0.75rem;
        color: #666;
        margin-bottom: 0.5rem;
    }

    .product-price {
        color: var(--secondary);
        font-weight: 700;
    }

    .product-stock {
        font-size: 0.75rem;
        color: var(--success);
        margin-top: 0.25rem;
    }

    .out-of-stock {
        opacity: 0.5;
        cursor: not-allowed !important;
    }

    .cart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f0f0f0;
    }

    .cart-count {
        background: var(--primary);
        color: white;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
    }

    .cart-items {
        flex: 1;
        overflow-y: auto;
        margin-bottom: 1.5rem;
    }

    .cart-item {
        display: flex;
        gap: 1rem;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 12px;
        margin-bottom: 0.75rem;
        animation: slideIn 0.3s;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .cart-item-icon {
        font-size: 2rem;
    }

    .cart-item-info {
        flex: 1;
    }

    .cart-item-name {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .cart-item-actions {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: flex-end;
    }

    .qty-controls {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .qty-btn {
        width: 28px;
        height: 28px;
        border: none;
        background: white;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-remove {
        background: none;
        border: none;
        color: var(--danger);
        cursor: pointer;
        font-size: 1.2rem;
    }

    .cart-summary {
        border-top: 2px solid #f0f0f0;
        padding-top: 1rem;
        margin-bottom: 1rem;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.75rem;
    }

    .summary-row.total {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--secondary);
        padding-top: 0.75rem;
        border-top: 2px solid #f0f0f0;
    }

    .payment-buttons {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.5rem;
        margin: 1rem 0;
    }

    .payment-btn {
        padding: 0.75rem;
        border: 2px solid #e0e0e0;
        background: white;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }

    .payment-btn.active {
        border-color: var(--primary);
        background: var(--light);
        color: var(--secondary);
    }

    .form-control-payment {
        width: 100%;
        padding: 0.75rem;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 1rem;
        margin-top: 0.5rem;
    }

    .change-amount {
        background: var(--success);
        color: white;
        padding: 1rem;
        border-radius: 12px;
        text-align: center;
        margin-top: 1rem;
        display: none;
    }

    .change-amount.show {
        display: block;
    }

    .btn-checkout {
        width: 100%;
        padding: 1.2rem;
        background: linear-gradient(135deg, var(--success), #059669);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 700;
        cursor: pointer;
        margin-top: 1rem;
    }

    .btn-checkout:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .empty-cart {
        text-align: center;
        padding: 3rem 1rem;
        color: #999;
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
    }

    .modal.show {
        display: flex;
    }

    .modal-content {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        max-width: 500px;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
    }

    .receipt {
        border: 2px dashed #ccc;
        padding: 1.5rem;
        border-radius: 12px;
        background: #fafafa;
    }

    @media print {
        body * {
            visibility: hidden;
        }
        .receipt, .receipt * {
            visibility: visible;
        }
    }
</style>
@endsection

@section('content')
<div class="topbar">
    <div class="topbar-left">
        <div class="logo">🛍️ DistroZone</div>
        <div class="store-status">
            <div class="status-dot"></div>
            <span>Toko Buka</span>
        </div>
    </div>
    <div style="display: flex; align-items: center; gap: 1.5rem;">
        <div class="user-info">
            <div class="user-avatar">👤</div>
            <div>
                <div style="font-weight: 600;" id="userName">Loading...</div>
                <div style="font-size: 0.85rem; opacity: 0.9;">Kasir</div>
            </div>
        </div>
        <button class="btn-logout" onclick="logout()">Logout</button>
    </div>
</div>

<div class="container-pos">
    <div class="products-section">
        <div class="search-bar">
            <span class="search-icon">🔍</span>
            <input type="text" class="search-input" placeholder="Cari produk..." id="searchInput">
        </div>

        <div class="categories">
            <button class="category-btn active" data-filter="all">Semua</button>
            <button class="category-btn" data-filter="pendek">Lengan Pendek</button>
            <button class="category-btn" data-filter="panjang">Lengan Panjang</button>
        </div>

        <div class="products-grid" id="productsGrid">
            <p style="text-align: center; color: #999;">Loading products...</p>
        </div>
    </div>

    <div class="cart-section">
        <div class="cart-header">
            <h3>🛒 Keranjang <span class="cart-count" id="cartCount">0</span></h3>
            <button class="btn-remove" onclick="clearCart()" style="font-size: 1rem;">Clear</button>
        </div>

        <div class="cart-items" id="cartItems">
            <div class="empty-cart">
                <div style="font-size: 4rem; margin-bottom: 1rem;">🛒</div>
                <p>Keranjang masih kosong</p>
            </div>
        </div>

        <div class="cart-summary" id="cartSummary" style="display: none;">
            <div class="summary-row total">
                <span>TOTAL:</span>
                <span id="total">Rp 0</span>
            </div>
        </div>

        <div class="payment-method">
            <label style="font-weight: 600; margin-bottom: 0.5rem; display: block;">Metode Pembayaran:</label>
            <div class="payment-buttons">
                <button class="payment-btn active" data-method="tunai">💵 Tunai</button>
                <button class="payment-btn" data-method="qris">📱 QRIS</button>
                <button class="payment-btn" data-method="transfer">🏦 Transfer</button>
            </div>

            <div id="paymentTunai">
                <input type="number" class="form-control-payment" id="bayarTunai" placeholder="Jumlah bayar...">
                <div class="change-amount" id="changeAmount">
                    <div style="font-size: 0.9rem; opacity: 0.9;">Kembalian:</div>
                    <div style="font-size: 1.5rem; font-weight: 700;" id="changeValue">Rp 0</div>
                </div>
            </div>
        </div>

        <button class="btn-checkout" id="btnCheckout" onclick="checkout()" disabled>Proses Transaksi</button>
    </div>
</div>

<div class="modal" id="receiptModal">
    <div class="modal-content">
        <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem;">
            <h3>Struk Pembelian</h3>
            <button onclick="closeReceipt()" style="border: none; background: none; font-size: 1.5rem; cursor: pointer;">×</button>
        </div>
        <div class="receipt" id="receiptContent"></div>
        <button onclick="printReceipt()" style="width: 100%; padding: 1rem; background: var(--primary); color: white; border: none; border-radius: 12px; font-weight: 600; margin-top: 1rem; cursor: pointer;">🖨️ Print Struk</button>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let products = [];
    let cart = [];
    let selectedPayment = 'tunai';
    const token = localStorage.getItem('token');
    const userData = JSON.parse(localStorage.getItem('user') || '{}');

    if (!token) {
        window.location.href = '{{ route("login") }}';
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('userName').textContent = userData.nama || 'Kasir';
        loadProducts();
        setupEventListeners();
    });

    async function loadProducts() {
        try {
            const response = await fetch(window.API_BASE_URL + '/kaos/active', {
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
            grid.innerHTML = '<p style="text-align: center; color: #999;">Tidak ada produk</p>';
            return;
        }
        grid.innerHTML = list.map(p => {
            const stock = p.stok ? p.stok.qty_tersedia : 0;
            const isOutOfStock = stock <= 0;
            return `
                <div class="product-card ${isOutOfStock ? 'out-of-stock' : ''}" onclick="${isOutOfStock ? '' : `addToCart('${p.id_kaos}')`}">
                    <div class="product-icon">${p.type_kaos === 'panjang' ? '🎽' : '👕'}</div>
                    <div class="product-name">${p.merek_kaos}</div>
                    <div class="product-size">${p.size} | ${p.warna_kaos}</div>
                    <div class="product-price">Rp ${parseInt(p.harga_jual).toLocaleString()}</div>
                    <div class="product-stock">Stok: ${stock}</div>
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

        document.querySelectorAll('.category-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                const filter = this.dataset.filter;
                const filtered = filter === 'all' ? products : products.filter(p => p.type_kaos === filter);
                displayProducts(filtered);
            });
        });

        document.querySelectorAll('.payment-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.payment-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                selectedPayment = this.dataset.method;
            });
        });

        document.getElementById('bayarTunai').addEventListener('input', function() {
            const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            const bayar = parseFloat(this.value) || 0;
            if (bayar >= total && bayar > 0) {
                document.getElementById('changeAmount').classList.add('show');
                document.getElementById('changeValue').textContent = `Rp ${(bayar - total).toLocaleString()}`;
            } else {
                document.getElementById('changeAmount').classList.remove('show');
            }
        });
    }

    function addToCart(productId) {
        const product = products.find(p => p.id_kaos === productId);
        if (!product) return;
        
        const stock = product.stok ? product.stok.qty_tersedia : 0;
        const existingItem = cart.find(item => item.id === productId);
        
        if (existingItem) {
            if (existingItem.qty >= stock) {
                alert('Stok tidak mencukupi!');
                return;
            }
            existingItem.qty++;
        } else {
            cart.push({
                id: productId,
                name: product.merek_kaos,
                size: product.size,
                color: product.warna_kaos,
                price: parseFloat(product.harga_jual),
                cost: parseFloat(product.harga_pokok),
                icon: product.type_kaos === 'panjang' ? '🎽' : '👕',
                qty: 1,
                maxQty: stock
            });
        }
        updateCart();
    }

    function updateCart() {
        const cartItems = document.getElementById('cartItems');
        const cartCount = document.getElementById('cartCount');
        const cartSummary = document.getElementById('cartSummary');
        const btnCheckout = document.getElementById('btnCheckout');

        if (cart.length === 0) {
            cartItems.innerHTML = '<div class="empty-cart"><div style="font-size: 4rem; margin-bottom: 1rem;">🛒</div><p>Keranjang masih kosong</p></div>';
            cartSummary.style.display = 'none';
            btnCheckout.disabled = true;
        } else {
            cartItems.innerHTML = cart.map(item => `
                <div class="cart-item">
                    <div class="cart-item-icon">${item.icon}</div>
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.name}</div>
                        <div style="font-size: 0.85rem; color: #666;">${item.size} | ${item.color}</div>
                        <div style="color: var(--secondary); font-weight: 600; margin-top: 0.25rem;">Rp ${(item.price * item.qty).toLocaleString()}</div>
                    </div>
                    <div class="cart-item-actions">
                        <button class="btn-remove" onclick="removeFromCart('${item.id}')">🗑️</button>
                        <div class="qty-controls">
                            <button class="qty-btn" onclick="updateQty('${item.id}', -1)">-</button>
                            <span style="font-weight: 600; min-width: 30px; text-align: center;">${item.qty}</span>
                            <button class="qty-btn" onclick="updateQty('${item.id}', 1)">+</button>
                        </div>
                    </div>
                </div>
            `).join('');

            const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            document.getElementById('total').textContent = `Rp ${total.toLocaleString()}`;
            cartSummary.style.display = 'block';
            btnCheckout.disabled = false;
        }

        const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
        cartCount.textContent = totalItems;
    }

    function updateQty(productId, change) {
        const item = cart.find(i => i.id === productId);
        if (!item) return;
        
        const newQty = item.qty + change;
        if (newQty <= 0) {
            removeFromCart(productId);
            return;
        }
        if (newQty > item.maxQty) {
            alert('Stok tidak mencukupi!');
            return;
        }
        item.qty = newQty;
        updateCart();
    }

    function removeFromCart(productId) {
        cart = cart.filter(item => item.id !== productId);
        updateCart();
    }

    function clearCart() {
        if (cart.length === 0) return;
        if (confirm('Yakin ingin mengosongkan keranjang?')) {
            cart = [];
            updateCart();
        }
    }

    async function checkout() {
        if (cart.length === 0) return;
        
        const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        let bayar = total;
        let kembalian = 0;

        if (selectedPayment === 'tunai') {
            bayar = parseFloat(document.getElementById('bayarTunai').value) || 0;
            if (bayar < total) {
                alert('Jumlah bayar kurang!');
                return;
            }
            kembalian = bayar - total;
        }

        const btnCheckout = document.getElementById('btnCheckout');
        btnCheckout.disabled = true;
        btnCheckout.textContent = 'Memproses...';

        try {
            const response = await fetch(window.API_BASE_URL + '/transaksi-offline', {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    id_karyawan: userData.id_karyawan,
                    metode_bayar: selectedPayment,
                    bayar: bayar,
                    kembalian: kembalian,
                    items: cart.map(item => ({
                        id_kaos: item.id,
                        qty: item.qty,
                        harga_satuan: item.price,
                        harga_pokok: item.cost
                    }))
                })
            });

            const data = await response.json();
            if (data.success) {
                showReceipt(data.data);
                cart = [];
                updateCart();
                loadProducts();
            } else {
                alert('Transaksi gagal: ' + data.message);
            }
        } catch (error) {
            alert('Terjadi kesalahan!');
        } finally {
            btnCheckout.disabled = false;
            btnCheckout.textContent = 'Proses Transaksi';
        }
    }

    function showReceipt(transaction) {
        const date = new Date(transaction.tgl_transaksi);
        document.getElementById('receiptContent').innerHTML = `
            <div style="text-align: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px dashed #ccc;">
                <div style="font-size: 2rem;">🛍️</div>
                <div style="font-size: 1.3rem; font-weight: 700;">DISTROZONE</div>
                <div style="font-size: 0.85rem; color: #666;">Jln. Raya Pegangsaan Timur No.29H<br>Kelapa Gading, Jakarta</div>
            </div>
            <div style="margin-bottom: 1rem; font-size: 0.9rem;">
                <p style="display: flex; justify-content: space-between;"><span>No. Transaksi:</span><span>${transaction.id_transaksi}</span></p>
                <p style="display: flex; justify-content: space-between;"><span>Tanggal:</span><span>${date.toLocaleDateString('id-ID')}</span></p>
                <p style="display: flex; justify-content: space-between;"><span>Kasir:</span><span>${userData.nama}</span></p>
            </div>
            <div style="margin-bottom: 1rem;">
                ${transaction.details.map(item => `
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.9rem;">
                        <div>${item.kaos?.merek_kaos} (${item.qty}x)</div>
                        <div>Rp ${parseInt(item.subtotal).toLocaleString()}</div>
                    </div>
                `).join('')}
            </div>
            <div style="border-top: 2px dashed #ccc; padding-top: 1rem; font-weight: 700;">
                <div style="display: flex; justify-content: space-between; font-size: 1.1rem;">
                    <div>TOTAL:</div>
                    <div>Rp ${parseInt(transaction.total_harga).toLocaleString()}</div>
                </div>
            </div>
            <div style="text-align: center; margin-top: 1rem; font-size: 0.85rem; color: #666;">
                <p>Terima kasih atas kunjungan Anda!</p>
            </div>
        `;
        document.getElementById('receiptModal').classList.add('show');
    }

    function closeReceipt() {
        document.getElementById('receiptModal').classList.remove('show');
    }

    function printReceipt() {
        window.print();
    }

    function logout() {
        if (confirm('Yakin ingin logout?')) {
            localStorage.clear();
            window.location.href = '{{ route("login") }}';
        }
    }
</script>
@endsection
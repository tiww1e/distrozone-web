@extends('layouts.app')

@section('title', 'Checkout - DistroZone')

@section('styles')
<style>
    body { background: #F8F9FA; }

    .navbar {
        background: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        padding: 1rem 2rem;
    }

    .container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 2rem;
    }

    .checkout-container {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 2rem;
    }

    .checkout-form {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #333;
    }

    .form-control {
        width: 100%;
        padding: 0.875rem;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(158, 202, 214, 0.1);
    }

    .order-summary {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        position: sticky;
        top: 100px;
        max-height: 90vh;
        overflow-y: auto;
    }

    .summary-item {
        display: flex;
        gap: 1rem;
        padding: 1rem;
        background: #F8F9FA;
        border-radius: 12px;
        margin-bottom: 1rem;
    }

    .summary-item-icon {
        font-size: 2rem;
    }

    .summary-item-info {
        flex: 1;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .summary-row.total {
        border-bottom: none;
        padding-top: 1rem;
        margin-top: 1rem;
        border-top: 2px solid #e0e0e0;
        font-size: 1.3rem;
        font-weight: 700;
    }

    .place-order-btn {
        width: 100%;
        padding: 1.2rem;
        background: linear-gradient(135deg, var(--success), #059669);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1.1rem;
        cursor: pointer;
        margin-top: 1.5rem;
        transition: all 0.3s;
    }

    .place-order-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    }

    .place-order-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .ongkir-info {
        background: #FEF3C7;
        padding: 1rem;
        border-radius: 10px;
        margin-top: 1rem;
        display: flex;
        align-items: start;
        gap: 0.5rem;
    }

    @media (max-width: 768px) {
        .checkout-container {
            grid-template-columns: 1fr;
        }
        .order-summary {
            position: relative;
            top: 0;
        }
    }
</style>
@endsection

@section('content')
<nav class="navbar">
    <div style="max-width: 1400px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
        <div style="font-size: 1.5rem; font-weight: 800;">🛍️ DistroZone</div>
        <div style="color: #666;">Checkout</div>
    </div>
</nav>

<div class="container">
    <div class="checkout-container">
        <!-- Checkout Form -->
        <div class="checkout-form">
            <h2 class="section-title">📦 Shipping Information</h2>
            
            <form id="checkoutForm">
                <div class="form-group">
                    <label class="form-label">Nama Penerima *</label>
                    <input type="text" name="nama_penerima" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">No. Telepon *</label>
                    <input type="tel" name="no_telepon_penerima" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Alamat Lengkap *</label>
                    <textarea name="alamat_pengiriman" class="form-control" rows="3" required></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Wilayah Pengiriman *</label>
                    <select name="wilayah_pengiriman" class="form-control" required onchange="calculateShipping()">
                        <option value="">Pilih Wilayah</option>
                        @foreach($ongkir as $region)
                        <option value="{{ $region['nama_wilayah'] }}" data-tarif="{{ $region['tarif_per_kg'] }}">
                            {{ $region['nama_wilayah'] }} - Rp {{ number_format($region['tarif_per_kg']) }}/kg
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="ongkir-info" id="ongkirInfo" style="display: none;">
                    <span>💡</span>
                    <div>
                        <strong>Shipping Calculation:</strong><br>
                        <span id="ongkirDetail"></span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Catatan (Optional)</label>
                    <textarea name="catatan_customer" class="form-control" rows="2" placeholder="Tambahkan catatan untuk pesanan..."></textarea>
                </div>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="order-summary">
            <h3 class="section-title">📋 Order Summary</h3>

            <div id="orderItems"></div>

            <div style="margin-top: 1.5rem;">
                <div class="summary-row">
                    <span>Subtotal (<span id="totalItems">0</span> items)</span>
                    <span id="subtotal">Rp 0</span>
                </div>

                <div class="summary-row">
                    <span>Shipping (<span id="beratKg">0</span> kg)</span>
                    <span id="ongkir">Rp 0</span>
                </div>

                <div class="summary-row total">
                    <strong>Total Pembayaran</strong>
                    <strong id="totalBayar">Rp 0</strong>
                </div>
            </div>

            <button class="place-order-btn" onclick="placeOrder()" id="placeOrderBtn">
                🛒 Place Order
            </button>

            <p style="text-align: center; color: #666; font-size: 0.9rem; margin-top: 1rem;">
                Setelah order, Anda akan diarahkan untuk upload bukti transfer
            </p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const token = localStorage.getItem('token');
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    let subtotalAmount = 0;
    let shippingCost = 0;
    let beratKg = 0;

    if (!token) {
        window.location.href = '{{ route("login") }}';
    }

    if (cart.length === 0) {
        alert('Your cart is empty!');
        window.location.href = '{{ route("customer.products") }}';
    }

    document.addEventListener('DOMContentLoaded', function() {
        displayOrderSummary();
    });

    function displayOrderSummary() {
        const orderItems = document.getElementById('orderItems');
        const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
        subtotalAmount = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);

        // Calculate weight (3 shirts = 1kg, round up)
        beratKg = Math.ceil(totalItems / 3);

        // Display items
        orderItems.innerHTML = cart.map(item => `
            <div class="summary-item">
                <div class="summary-item-icon">${item.icon}</div>
                <div class="summary-item-info">
                    <div style="font-weight: 600;">${item.name}</div>
                    <div style="font-size: 0.9rem; color: #666;">${item.size} | ${item.color}</div>
                    <div style="color: var(--secondary); font-weight: 600;">
                        ${item.qty} x Rp ${item.price.toLocaleString()}
                    </div>
                </div>
            </div>
        `).join('');

        // Update summary
        document.getElementById('totalItems').textContent = totalItems;
        document.getElementById('subtotal').textContent = 'Rp ' + subtotalAmount.toLocaleString();
        document.getElementById('beratKg').textContent = beratKg;
        
        updateTotal();
    }

    function calculateShipping() {
        const select = document.querySelector('select[name="wilayah_pengiriman"]');
        const selectedOption = select.options[select.selectedIndex];
        
        if (selectedOption.value) {
            const tarifPerKg = parseFloat(selectedOption.dataset.tarif);
            shippingCost = beratKg * tarifPerKg;
            
            document.getElementById('ongkir').textContent = 'Rp ' + shippingCost.toLocaleString();
            
            // Show shipping info
            const ongkirInfo = document.getElementById('ongkirInfo');
            const ongkirDetail = document.getElementById('ongkirDetail');
            
            const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
            ongkirDetail.innerHTML = `
                ${totalQty} items = ${beratKg} kg × Rp ${tarifPerKg.toLocaleString()}/kg = Rp ${shippingCost.toLocaleString()}
            `;
            ongkirInfo.style.display = 'flex';
        } else {
            shippingCost = 0;
            document.getElementById('ongkir').textContent = 'Rp 0';
            document.getElementById('ongkirInfo').style.display = 'none';
        }
        
        updateTotal();
    }

    function updateTotal() {
        const total = subtotalAmount + shippingCost;
        document.getElementById('totalBayar').textContent = 'Rp ' + total.toLocaleString();
    }

    async function placeOrder() {
        const form = document.getElementById('checkoutForm');
        
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const formData = new FormData(form);
        
        if (!formData.get('wilayah_pengiriman')) {
            alert('Pilih wilayah pengiriman!');
            return;
        }

        // Prepare order data
        const orderData = {
            items: cart.map(item => ({
                id_kaos: item.id,
                qty: item.qty
            })),
            nama_penerima: formData.get('nama_penerima'),
            no_telepon_penerima: formData.get('no_telepon_penerima'),
            alamat_pengiriman: formData.get('alamat_pengiriman'),
            wilayah_pengiriman: formData.get('wilayah_pengiriman'),
            catatan_customer: formData.get('catatan_customer')
        };

        // Disable button
        const btn = document.getElementById('placeOrderBtn');
        btn.disabled = true;
        btn.textContent = 'Processing...';

        try {
            const response = await fetch('{{ route("customer.checkout.process") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(orderData)
            });

            if (response.redirected) {
                // Clear cart
                localStorage.removeItem('cart');
                window.location.href = response.url;
                return;
            }

            const data = await response.json();
            
            if (data.success) {
                // Clear cart
                localStorage.removeItem('cart');
                window.location.href = '{{ route("customer.payment.upload", ":id") }}'.replace(':id', data.data.id_pesanan);
            } else {
                alert('Order failed: ' + (data.message || 'Unknown error'));
                btn.disabled = false;
                btn.textContent = '🛒 Place Order';
            }

        } catch (error) {
            console.error('Error:', error);
            alert('Connection error. Please try again.');
            btn.disabled = false;
            btn.textContent = '🛒 Place Order';
        }
    }
</script>
@endsection
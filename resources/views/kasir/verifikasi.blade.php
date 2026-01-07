@extends('layouts.app')

@section('title', 'Payment Verification - DistroZone')

@section('styles')
<style>
    body {
        background: #F8F9FA;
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

    .logo {
        font-size: 1.5rem;
        font-weight: 800;
    }

    .container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 2rem;
    }

    .page-header {
        background: white;
        padding: 1.5rem 2rem;
        border-radius: 20px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    }

    .tabs {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        border-bottom: 2px solid #e0e0e0;
    }

    .tab {
        padding: 1rem 2rem;
        border: none;
        background: none;
        cursor: pointer;
        font-weight: 600;
        color: #666;
        border-bottom: 3px solid transparent;
        transition: all 0.3s;
    }

    .tab.active {
        color: var(--primary);
        border-bottom-color: var(--primary);
    }

    .orders-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
        gap: 1.5rem;
    }

    .order-card {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        transition: all 0.3s;
    }

    .order-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f0f0f0;
    }

    .order-id {
        font-weight: 700;
        font-size: 1.1rem;
    }

    .status-badge {
        padding: 0.4rem 1rem;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .status-pending {
        background: #FEF3C7;
        color: #92400E;
    }

    .status-verified {
        background: #D1FAE5;
        color: #065F46;
    }

    .status-rejected {
        background: #FEE2E2;
        color: #991B1B;
    }

    .customer-info {
        margin-bottom: 1rem;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }

    .order-items {
        background: #F8F9FA;
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 1rem;
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
    }

    .payment-proof {
        margin: 1rem 0;
        text-align: center;
    }

    .payment-proof img {
        max-width: 100%;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        cursor: pointer;
    }

    .action-buttons {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
        margin-top: 1rem;
    }

    .btn-verify {
        padding: 0.875rem;
        background: var(--success);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-verify:hover {
        background: #059669;
        transform: translateY(-2px);
    }

    .btn-reject {
        padding: 0.875rem;
        background: var(--danger);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-reject:hover {
        background: #dc2626;
        transform: translateY(-2px);
    }

    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.8);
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
        max-width: 500px;
        width: 100%;
    }

    .modal img {
        width: 100%;
        border-radius: 12px;
        margin-bottom: 1rem;
    }

    @media (max-width: 768px) {
        .orders-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="topbar">
    <div class="logo">🛍️ DistroZone</div>
    <div style="display: flex; align-items: center; gap: 1.5rem;">
        <span id="userName">Kasir</span>
        <button onclick="logout()" style="background: rgba(255,255,255,0.2); border: none; padding: 0.6rem 1.2rem; border-radius: 8px; color: white; cursor: pointer; font-weight: 600;">Logout</button>
    </div>
</div>

<div class="container">
    <div class="page-header">
        <h1 style="font-size: 1.8rem; font-weight: 800; margin-bottom: 0.5rem;">Payment Verification</h1>
        <p style="color: #666;">Verify customer payment proofs</p>
    </div>

    <div class="tabs">
        <button class="tab active" data-status="waiting_verification" onclick="filterOrders('waiting_verification')">
            ⏳ Pending (<span id="pendingCount">0</span>)
        </button>
        <button class="tab" data-status="verified" onclick="filterOrders('verified')">
            ✅ Verified (<span id="verifiedCount">0</span>)
        </button>
        <button class="tab" data-status="rejected" onclick="filterOrders('rejected')">
            ❌ Rejected (<span id="rejectedCount">0</span>)
        </button>
    </div>

    <div class="orders-grid" id="ordersGrid">
        <p style="text-align: center; color: #999; grid-column: 1/-1;">Loading orders...</p>
    </div>
</div>

<!-- Image Preview Modal -->
<div class="modal" id="imageModal" onclick="closeImageModal()">
    <div class="modal-content" onclick="event.stopPropagation()">
        <img id="modalImage" src="" alt="Payment Proof">
        <button onclick="closeImageModal()" class="btn btn-primary" style="width: 100%;">Close</button>
    </div>
</div>

<!-- Reject Reason Modal -->
<div class="modal" id="rejectModal">
    <div class="modal-content" onclick="event.stopPropagation()">
        <h3 style="margin-bottom: 1rem;">Reject Payment</h3>
        <textarea id="rejectReason" class="form-control" rows="4" placeholder="Enter rejection reason..."></textarea>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; margin-top: 1rem;">
            <button onclick="closeRejectModal()" class="btn btn-outline">Cancel</button>
            <button onclick="confirmReject()" class="btn btn-danger">Reject</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const token = localStorage.getItem('token');
    const userData = JSON.parse(localStorage.getItem('user') || '{}');
    let orders = [];
    let currentStatus = 'waiting_verification';
    let rejectOrderId = null;

    if (!token) {
        window.location.href = '{{ route("login") }}';
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('userName').textContent = userData.nama || 'Kasir';
        loadOrders();
    });

    async function loadOrders() {
        try {
            const response = await fetch(window.API_BASE_URL + '/pesanan-online', {
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            
            if (data.success) {
                orders = data.data;
                updateCounts();
                displayOrders(currentStatus);
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    function updateCounts() {
        document.getElementById('pendingCount').textContent = 
            orders.filter(o => o.status === 'waiting_verification').length;
        document.getElementById('verifiedCount').textContent = 
            orders.filter(o => o.status === 'verified').length;
        document.getElementById('rejectedCount').textContent = 
            orders.filter(o => o.status === 'rejected').length;
    }

    function filterOrders(status) {
        currentStatus = status;
        document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
        document.querySelector(`[data-status="${status}"]`).classList.add('active');
        displayOrders(status);
    }

    function displayOrders(status) {
        const grid = document.getElementById('ordersGrid');
        const filtered = orders.filter(o => o.status === status);

        if (filtered.length === 0) {
            grid.innerHTML = '<p style="text-align: center; color: #999; grid-column: 1/-1;">No orders found</p>';
            return;
        }

        grid.innerHTML = filtered.map(order => {
            const statusClass = order.status === 'verified' ? 'verified' : 
                               order.status === 'rejected' ? 'rejected' : 'pending';
            
            const date = new Date(order.tgl_pesanan);
            
            return `
                <div class="order-card">
                    <div class="order-header">
                        <div class="order-id">${order.id_pesanan}</div>
                        <div class="status-badge status-${statusClass}">
                            ${order.status === 'verified' ? '✅ Verified' : 
                              order.status === 'rejected' ? '❌ Rejected' : '⏳ Pending'}
                        </div>
                    </div>

                    <div class="customer-info">
                        <div class="info-row">
                            <span>Customer:</span>
                            <strong>${order.nama_penerima}</strong>
                        </div>
                        <div class="info-row">
                            <span>Phone:</span>
                            <span>${order.no_telepon_penerima}</span>
                        </div>
                        <div class="info-row">
                            <span>Date:</span>
                            <span>${date.toLocaleDateString('id-ID')}</span>
                        </div>
                        <div class="info-row">
                            <span>Shipping:</span>
                            <span>${order.wilayah_pengiriman}</span>
                        </div>
                    </div>

                    <div class="order-items">
                        ${order.details?.map(item => `
                            <div class="order-item">
                                <span>${item.kaos?.merek_kaos || 'Product'} (${item.qty}x)</span>
                                <span>Rp ${parseInt(item.subtotal).toLocaleString()}</span>
                            </div>
                        `).join('') || ''}
                        <div style="border-top: 2px solid #e0e0e0; margin-top: 0.75rem; padding-top: 0.75rem;">
                            <div class="order-item" style="font-weight: 600;">
                                <span>Subtotal:</span>
                                <span>Rp ${parseInt(order.subtotal_produk).toLocaleString()}</span>
                            </div>
                            <div class="order-item">
                                <span>Shipping:</span>
                                <span>Rp ${parseInt(order.ongkir).toLocaleString()}</span>
                            </div>
                            <div class="order-item" style="font-size: 1.1rem; font-weight: 700; color: var(--secondary);">
                                <span>TOTAL:</span>
                                <span>Rp ${parseInt(order.total_bayar).toLocaleString()}</span>
                            </div>
                        </div>
                    </div>

                    ${order.verifikasi_pembayaran?.bukti_transfer ? `
                        <div class="payment-proof">
                            <img src="${window.APP_URL}/storage/${order.verifikasi_pembayaran.bukti_transfer}" 
                                 onclick="showImage('${window.APP_URL}/storage/${order.verifikasi_pembayaran.bukti_transfer}')"
                                 alt="Payment Proof"
                                 style="max-height: 200px; object-fit: cover;">
                            <p style="margin-top: 0.5rem; font-size: 0.9rem; color: #666;">Click to view full image</p>
                        </div>
                    ` : '<p style="text-align: center; color: #999;">No payment proof</p>'}

                    ${order.status === 'waiting_verification' ? `
                        <div class="action-buttons">
                            <button class="btn-verify" onclick="verifyPayment('${order.id_pesanan}')">
                                ✅ Verify
                            </button>
                            <button class="btn-reject" onclick="showRejectModal('${order.id_pesanan}')">
                                ❌ Reject
                            </button>
                        </div>
                    ` : ''}

                    ${order.status === 'rejected' && order.verifikasi_pembayaran?.alasan_reject ? `
                        <div style="background: #FEE2E2; padding: 1rem; border-radius: 10px; margin-top: 1rem;">
                            <strong style="color: #991B1B;">Rejection Reason:</strong>
                            <p style="margin-top: 0.5rem; color: #666;">${order.verifikasi_pembayaran.alasan_reject}</p>
                        </div>
                    ` : ''}
                </div>
            `;
        }).join('');
    }

    function showImage(src) {
        document.getElementById('modalImage').src = src;
        document.getElementById('imageModal').classList.add('show');
    }

    function closeImageModal() {
        document.getElementById('imageModal').classList.remove('show');
    }

    function showRejectModal(orderId) {
        rejectOrderId = orderId;
        document.getElementById('rejectModal').classList.add('show');
    }

    function closeRejectModal() {
        rejectOrderId = null;
        document.getElementById('rejectReason').value = '';
        document.getElementById('rejectModal').classList.remove('show');
    }

    async function verifyPayment(orderId) {
        if (!confirm('Are you sure you want to verify this payment?')) return;

        try {
            const response = await fetch(window.API_BASE_URL + `/verifikasi/${orderId}/verify`, {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            
            if (data.success) {
                alert('Payment verified successfully!');
                loadOrders();
            } else {
                alert('Error: ' + data.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Failed to verify payment');
        }
    }

    async function confirmReject() {
        const reason = document.getElementById('rejectReason').value.trim();
        
        if (!reason) {
            alert('Please enter rejection reason');
            return;
        }

        try {
            const response = await fetch(window.API_BASE_URL + `/verifikasi/${rejectOrderId}/reject`, {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ alasan_reject: reason })
            });

            const data = await response.json();
            
            if (data.success) {
                alert('Payment rejected!');
                closeRejectModal();
                loadOrders();
            } else {
                alert('Error: ' + data.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Failed to reject payment');
        }
    }

    function logout() {
        if (confirm('Yakin ingin logout?')) {
            localStorage.clear();
            window.location.href = '{{ route("login") }}';
        }
    }
</script>
@endsection
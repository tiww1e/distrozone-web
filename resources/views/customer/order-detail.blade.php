@extends('layouts.app')

@section('title', 'Order Detail - DistroZone')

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

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--secondary);
        text-decoration: none;
        font-weight: 600;
        margin-bottom: 1.5rem;
    }

    .detail-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }

    .card {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    }

    .card-title {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .status-badge {
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1rem;
    }

    .status-pending { background: #FEF3C7; color: #92400E; }
    .status-waiting { background: #DBEAFE; color: #1E40AF; }
    .status-verified { background: #D1FAE5; color: #065F46; }
    .status-processing { background: #E0E7FF; color: #3730A3; }
    .status-shipped { background: #C7D2FE; color: #4338CA; }
    .status-completed { background: #BBF7D0; color: #166534; }
    .status-cancelled { background: #FEE2E2; color: #991B1B; }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #666;
    }

    .info-value {
        font-weight: 600;
        text-align: right;
    }

    .order-item {
        display: flex;
        gap: 1rem;
        padding: 1rem;
        background: #F8F9FA;
        border-radius: 12px;
        margin-bottom: 1rem;
    }

    .item-icon {
        font-size: 2.5rem;
    }

    .timeline {
        position: relative;
        padding-left: 2rem;
    }

    .timeline-item {
        position: relative;
        padding-bottom: 2rem;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -1.5rem;
        top: 0;
        width: 2px;
        height: 100%;
        background: #e0e0e0;
    }

    .timeline-item:last-child::before {
        display: none;
    }

    .timeline-dot {
        position: absolute;
        left: -2rem;
        top: 0;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: white;
        border: 3px solid #e0e0e0;
    }

    .timeline-dot.active {
        background: var(--success);
        border-color: var(--success);
    }

    .timeline-content {
        padding-left: 1rem;
    }

    .timeline-title {
        font-weight: 700;
        margin-bottom: 0.25rem;
    }

    .timeline-time {
        font-size: 0.85rem;
        color: #666;
    }

    .total-section {
        background: #F8F9FA;
        padding: 1.5rem;
        border-radius: 12px;
        margin-top: 1rem;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
    }

    .total-row.grand {
        border-top: 2px solid #e0e0e0;
        padding-top: 1rem;
        margin-top: 0.5rem;
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--secondary);
    }

    .action-btns {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .btn-action {
        flex: 1;
        padding: 1rem;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-upload {
        background: var(--success);
        color: white;
    }

    .btn-cancel {
        background: var(--danger);
        color: white;
    }

    @media (max-width: 968px) {
        .detail-container {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<nav class="navbar">
    <div style="max-width: 1400px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
        <div style="font-size: 1.5rem; font-weight: 800;">🛍️ DistroZone</div>
    </div>
</nav>

<div class="container">
    <a href="{{ route('customer.orders') }}" class="back-btn">
        ← Back to Orders
    </a>

    <div id="orderContent">
        <div style="text-align: center; padding: 4rem 2rem; color: #999;">
            Loading order details...
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const token = localStorage.getItem('token');
    const orderId = '{{ $id ?? '' }}';

    if (!token) {
        window.location.href = '{{ route("login") }}';
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (orderId) {
            loadOrderDetail();
        }
    });

    async function loadOrderDetail() {
        try {
            const response = await fetch(window.API_BASE_URL + '/customer/pesanan/' + orderId, {
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (data.success) {
                displayOrderDetail(data.data);
            } else {
                showError('Order not found');
            }
        } catch (error) {
            console.error('Error:', error);
            showError('Failed to load order');
        }
    }

    function displayOrderDetail(order) {
        const statusClass = 'status-' + order.status.split('_')[0];
        const statusLabel = getStatusLabel(order.status);
        const canCancel = ['pending_payment', 'waiting_verification'].includes(order.status);
        const canUpload = order.status === 'pending_payment';

        document.getElementById('orderContent').innerHTML = `
            <div style="text-align: center; margin-bottom: 2rem;">
                <h1 style="font-size: 2rem; font-weight: 800; margin-bottom: 0.5rem;">
                    Order #${order.id_pesanan}
                </h1>
                <span class="status-badge ${statusClass}">${statusLabel}</span>
            </div>

            <div class="detail-container">
                <!-- Left Column -->
                <div>
                    <!-- Order Items -->
                    <div class="card">
                        <h3 class="card-title">📦 Order Items</h3>
                        ${order.items.map(item => `
                            <div class="order-item">
                                <div class="item-icon">${item.kaos.type_kaos === 'panjang' ? '🎽' : '👕'}</div>
                                <div style="flex: 1;">
                                    <div style="font-weight: 700;">${item.kaos.merek_kaos}</div>
                                    <div style="color: #666; font-size: 0.9rem;">
                                        ${item.kaos.size} | ${item.kaos.warna_kaos}
                                    </div>
                                    <div style="margin-top: 0.5rem;">
                                        ${item.qty} x Rp ${parseInt(item.harga_satuan).toLocaleString()}
                                    </div>
                                </div>
                                <div style="font-weight: 700; color: var(--secondary);">
                                    Rp ${parseInt(item.subtotal).toLocaleString()}
                                </div>
                            </div>
                        `).join('')}

                        <div class="total-section">
                            <div class="total-row">
                                <span>Subtotal</span>
                                <strong>Rp ${parseInt(order.subtotal_produk).toLocaleString()}</strong>
                            </div>
                            <div class="total-row">
                                <span>Shipping (${order.wilayah_pengiriman})</span>
                                <strong>Rp ${parseInt(order.ongkir).toLocaleString()}</strong>
                            </div>
                            <div class="total-row grand">
                                <span>Total Payment</span>
                                <strong>Rp ${parseInt(order.total_bayar).toLocaleString()}</strong>
                            </div>
                        </div>

                        ${canUpload || canCancel ? `
                            <div class="action-btns">
                                ${canUpload ? `
                                    <button class="btn-action btn-upload" onclick="goToPayment()">
                                        📸 Upload Payment Proof
                                    </button>
                                ` : ''}
                                ${canCancel ? `
                                    <button class="btn-action btn-cancel" onclick="cancelOrder()">
                                        ❌ Cancel Order
                                    </button>
                                ` : ''}
                            </div>
                        ` : ''}
                    </div>

                    <!-- Shipping Info -->
                    <div class="card" style="margin-top: 1.5rem;">
                        <h3 class="card-title">🚚 Shipping Information</h3>
                        <div class="info-row">
                            <span class="info-label">Recipient</span>
                            <span class="info-value">${order.nama_penerima}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Phone</span>
                            <span class="info-value">${order.no_telepon_penerima}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Address</span>
                            <span class="info-value">${order.alamat_pengiriman}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Region</span>
                            <span class="info-value">${order.wilayah_pengiriman}</span>
                        </div>
                        ${order.resi ? `
                            <div class="info-row">
                                <span class="info-label">Tracking Number</span>
                                <span class="info-value" style="font-family: monospace;">${order.resi.no_resi}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Courier</span>
                                <span class="info-value">${order.resi.ekspedisi}</span>
                            </div>
                        ` : ''}
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <!-- Order Timeline -->
                    <div class="card">
                        <h3 class="card-title">📍 Order Timeline</h3>
                        <div class="timeline">
                            ${generateTimeline(order)}
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    function generateTimeline(order) {
        const timeline = [
            { status: 'pending_payment', label: 'Order Placed', time: order.tgl_pesanan },
            { status: 'waiting_verification', label: 'Payment Proof Uploaded', time: order.verifikasi?.upload_at || null },
            { status: 'verified', label: 'Payment Verified', time: order.verified_at || null },
            { status: 'processing', label: 'Order Processing', time: null },
            { status: 'shipped', label: 'Order Shipped', time: order.resi?.tgl_kirim || null },
            { status: 'completed', label: 'Order Completed', time: null }
        ];

        const currentStatuses = ['pending_payment', 'waiting_verification', 'verified', 'processing', 'shipped', 'completed'];
        const currentIndex = currentStatuses.indexOf(order.status);

        return timeline.map((step, index) => {
            const isActive = index <= currentIndex;
            const isRejected = order.status === 'rejected' || order.status === 'cancelled';

            if (isRejected && index === 1) {
                return `
                    <div class="timeline-item">
                        <div class="timeline-dot" style="background: var(--danger); border-color: var(--danger);"></div>
                        <div class="timeline-content">
                            <div class="timeline-title" style="color: var(--danger);">
                                ${order.status === 'cancelled' ? 'Order Cancelled' : 'Payment Rejected'}
                            </div>
                            <div class="timeline-time">
                                ${order.verifikasi?.alasan_reject || 'Cancelled by customer'}
                            </div>
                        </div>
                    </div>
                `;
            }

            return `
                <div class="timeline-item">
                    <div class="timeline-dot ${isActive ? 'active' : ''}"></div>
                    <div class="timeline-content">
                        <div class="timeline-title ${isActive ? '' : 'style="color: #999;"'}">${step.label}</div>
                        ${step.time ? `<div class="timeline-time">${formatDateTime(step.time)}</div>` : 
                            (isActive ? '<div class="timeline-time">In progress...</div>' : '')}
                    </div>
                </div>
            `;
        }).join('');
    }

    function getStatusLabel(status) {
        const labels = {
            'pending_payment': '🟡 Pending Payment',
            'waiting_verification': '🟠 Waiting Verification',
            'verified': '🟢 Payment Verified',
            'processing': '🔵 Processing',
            'shipped': '🚚 Shipped',
            'completed': '✅ Completed',
            'cancelled': '❌ Cancelled',
            'rejected': '❌ Rejected'
        };
        return labels[status] || status;
    }

    function formatDateTime(dateString) {
        const date = new Date(dateString);
        const options = { 
            year: 'numeric', 
            month: 'short', 
            day: 'numeric', 
            hour: '2-digit', 
            minute: '2-digit' 
        };
        return date.toLocaleDateString('id-ID', options);
    }

    function goToPayment() {
        window.location.href = '{{ route("customer.payment.upload", ":id") }}'.replace(':id', orderId);
    }

    async function cancelOrder() {
        if (!confirm('Are you sure you want to cancel this order?')) return;

        try {
            const response = await fetch(`{{ route('customer.orders.cancel', ':id') }}`.replace(':id', orderId), {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (data.success) {
                alert('Order cancelled successfully!');
                loadOrderDetail();
            } else {
                alert('Failed to cancel: ' + (data.message || 'Unknown error'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Failed to cancel order');
        }
    }

    function showError(message) {
        document.getElementById('orderContent').innerHTML = `
            <div style="text-align: center; padding: 4rem 2rem; color: #999;">
                <div style="font-size: 5rem; margin-bottom: 1rem;">❌</div>
                <h3>${message}</h3>
                <a href="{{ route('customer.orders') }}" class="btn btn-primary" style="margin-top: 1rem;">
                    Back to Orders
                </a>
            </div>
        `;
    }
</script>
@endsection
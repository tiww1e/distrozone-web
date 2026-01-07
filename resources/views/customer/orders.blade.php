@extends('layouts.app')

@section('title', 'My Orders - DistroZone')

@section('styles')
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

    .filter-tabs {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    .tab-btn {
        padding: 0.75rem 1.5rem;
        border: 2px solid #e0e0e0;
        background: white;
        border-radius: 50px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }

    .tab-btn.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .orders-list {
        display: flex;
        flex-direction: column;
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

    .order-date {
        color: #666;
        font-size: 0.9rem;
    }

    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .status-pending { background: #FEF3C7; color: #92400E; }
    .status-waiting { background: #DBEAFE; color: #1E40AF; }
    .status-verified { background: #D1FAE5; color: #065F46; }
    .status-processing { background: #E0E7FF; color: #3730A3; }
    .status-shipped { background: #C7D2FE; color: #4338CA; }
    .status-completed { background: #BBF7D0; color: #166534; }
    .status-cancelled { background: #FEE2E2; color: #991B1B; }

    .order-items {
        margin: 1rem 0;
    }

    .order-item {
        display: flex;
        gap: 1rem;
        padding: 0.75rem;
        background: #F8F9FA;
        border-radius: 10px;
        margin-bottom: 0.5rem;
    }

    .item-icon {
        font-size: 2rem;
    }

    .order-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 2px solid #f0f0f0;
    }

    .order-total {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--secondary);
    }

    .order-actions {
        display: flex;
        gap: 0.5rem;
    }

    .btn-detail {
        padding: 0.75rem 1.5rem;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
    }

    .btn-cancel {
        padding: 0.75rem 1.5rem;
        background: var(--danger);
        color: white;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #999;
    }

    .empty-icon {
        font-size: 5rem;
        margin-bottom: 1rem;
    }

    @media (max-width: 768px) {
        .order-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .order-footer {
            flex-direction: column;
            gap: 1rem;
        }

        .order-actions {
            width: 100%;
        }

        .btn-detail, .btn-cancel {
            flex: 1;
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
            <li><a href="{{ route('customer.orders') }}" style="color: var(--primary);">Orders</a></li>
            <li><a href="{{ route('customer.profile') }}">Profile</a></li>
            <li><a href="#" onclick="logout()">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <div class="page-header">
        <h1>📦 My Orders</h1>
        <p style="color: #666; font-size: 1.1rem;">Track and manage your orders</p>
    </div>

    <div class="filter-tabs">
        <button class="tab-btn active" data-status="all">All Orders</button>
        <button class="tab-btn" data-status="pending_payment">🟡 Pending</button>
        <button class="tab-btn" data-status="waiting_verification">🟠 Waiting</button>
        <button class="tab-btn" data-status="verified">🟢 Verified</button>
        <button class="tab-btn" data-status="shipped">🚚 Shipped</button>
        <button class="tab-btn" data-status="completed">✅ Completed</button>
    </div>

    <div class="orders-list" id="ordersList">
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <h3>Loading orders...</h3>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const token = localStorage.getItem('token');
    let allOrders = [];
    let currentFilter = 'all';

    if (!token) {
        window.location.href = '{{ route("login") }}';
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadOrders();
        setupFilters();
    });

    async function loadOrders() {
        try {
            const response = await fetch(window.API_BASE_URL + '/customer/pesanan', {
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            
            if (data.success) {
                allOrders = data.data;
                displayOrders(allOrders);
            } else {
                showEmptyState('Failed to load orders');
            }
        } catch (error) {
            console.error('Error:', error);
            showEmptyState('Connection error');
        }
    }

    function setupFilters() {
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                currentFilter = this.dataset.status;
                const filtered = currentFilter === 'all' 
                    ? allOrders 
                    : allOrders.filter(o => o.status === currentFilter);
                
                displayOrders(filtered);
            });
        });
    }

    function displayOrders(orders) {
        const container = document.getElementById('ordersList');

        if (orders.length === 0) {
            showEmptyState('No orders found');
            return;
        }

        container.innerHTML = orders.map(order => {
            const statusClass = 'status-' + order.status.split('_')[0];
            const statusLabel = getStatusLabel(order.status);
            const canCancel = ['pending_payment', 'waiting_verification'].includes(order.status);

            return `
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <div class="order-id">Order #${order.id_pesanan}</div>
                            <div class="order-date">${formatDate(order.tgl_pesanan)}</div>
                        </div>
                        <span class="status-badge ${statusClass}">${statusLabel}</span>
                    </div>

                    <div class="order-items">
                        ${order.items.slice(0, 2).map(item => `
                            <div class="order-item">
                                <div class="item-icon">${item.kaos.type_kaos === 'panjang' ? '🎽' : '👕'}</div>
                                <div style="flex: 1;">
                                    <div style="font-weight: 600;">${item.kaos.merek_kaos}</div>
                                    <div style="font-size: 0.9rem; color: #666;">
                                        ${item.qty}x - ${item.kaos.size} | ${item.kaos.warna_kaos}
                                    </div>
                                </div>
                                <div style="font-weight: 600; color: var(--secondary);">
                                    Rp ${parseInt(item.subtotal).toLocaleString()}
                                </div>
                            </div>
                        `).join('')}
                        ${order.items.length > 2 ? `<div style="text-align: center; color: #666; font-size: 0.9rem;">+${order.items.length - 2} more items</div>` : ''}
                    </div>

                    <div class="order-footer">
                        <div class="order-total">
                            Total: Rp ${parseInt(order.total_bayar).toLocaleString()}
                        </div>
                        <div class="order-actions">
                            <a href="{{ route('customer.orders.detail', ':id') }}" class="btn-detail">
                                View Detail
                            </a>
                            ${canCancel ? `<button class="btn-cancel" onclick="cancelOrder('${order.id_pesanan}')">Cancel</button>` : ''}
                        </div>
                    </div>
                </div>
            `.replace(':id', order.id_pesanan);
        }).join('');
    }

    function showEmptyState(message) {
        document.getElementById('ordersList').innerHTML = `
            <div class="empty-state">
                <div class="empty-icon">📦</div>
                <h3>${message}</h3>
                <a href="{{ route('customer.products') }}" class="btn btn-primary" style="margin-top: 1rem;">
                    Start Shopping
                </a>
            </div>
        `;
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

    function formatDate(dateString) {
        const date = new Date(dateString);
        const options = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
        return date.toLocaleDateString('id-ID', options);
    }

    async function cancelOrder(orderId) {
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
                loadOrders();
            } else {
                alert('Failed to cancel: ' + (data.message || 'Unknown error'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Failed to cancel order');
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
@extends('layouts.app')

@section('title', 'Admin Dashboard - DistroZone')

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
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.5rem;
        font-weight: 800;
    }

    .sidebar-menu {
        list-style: none;
    }

    .sidebar-menu li {
        margin-bottom: 0.5rem;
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

    .topbar {
        background: white;
        padding: 1.5rem 2rem;
        border-radius: 20px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .topbar-title h1 {
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 0.25rem;
    }

    .topbar-title p {
        color: #666;
    }

    .topbar-actions {
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .user-profile {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.5rem 1rem;
        background: var(--light);
        border-radius: 50px;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    }

    .stat-info h3 {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: #666;
        font-size: 0.9rem;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
    }

    .stat-card.blue .stat-icon {
        background: linear-gradient(135deg, #3B82F6, #1D4ED8);
    }

    .stat-card.green .stat-icon {
        background: linear-gradient(135deg, #10B981, #059669);
    }

    .stat-card.purple .stat-icon {
        background: linear-gradient(135deg, #8B5CF6, #6D28D9);
    }

    .stat-card.orange .stat-icon {
        background: linear-gradient(135deg, #F59E0B, #D97706);
    }

    .content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .chart-card,
    .activity-card {
        background: white;
        padding: 1.5rem;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .card-title {
        font-size: 1.3rem;
        font-weight: 700;
    }

    .chart-container {
        height: 300px;
        position: relative;
    }

    .activity-item {
        display: flex;
        gap: 1rem;
        padding: 1rem;
        background: #F8F9FA;
        border-radius: 12px;
        margin-bottom: 0.75rem;
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        background: var(--primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .activity-content {
        flex: 1;
    }

    .activity-title {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .activity-time {
        font-size: 0.85rem;
        color: #666;
    }

    .products-table {
        background: white;
        padding: 1.5rem;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: var(--light);
    }

    th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        border-bottom: 2px solid #e0e0e0;
    }

    td {
        padding: 1rem;
        border-bottom: 1px solid #f0f0f0;
    }

    tbody tr:hover {
        background: #F8F9FA;
    }

    .stock-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .stock-badge.high {
        background: #D1FAE5;
        color: #065F46;
    }

    .stock-badge.medium {
        background: #FEF3C7;
        color: #92400E;
    }

    .stock-badge.low {
        background: #FEE2E2;
        color: #991B1B;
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

        .content-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="admin-container">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            🛍️ DistroZone
        </div>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="active">
                    <span>📊</span>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.products') }}">
                    <span>👕</span>
                    <span>Products</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.karyawan') }}">
                    <span>👥</span>
                    <span>Employees</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.laporan') }}">
                    <span>📈</span>
                    <span>Reports</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.settings') }}">
                    <span>⚙️</span>
                    <span>Settings</span>
                </a>
            </li>
            <li>
                <a href="#" onclick="logout()">
                    <span>🚪</span>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-title">
                <h1>Dashboard</h1>
                <p>Welcome back, <span id="userName">Admin</span>! 👋</p>
            </div>
            <div class="topbar-actions">
                <div class="user-profile">
                    <div class="user-avatar">👑</div>
                    <div>
                        <div style="font-weight: 600; font-size: 0.9rem;">Admin</div>
                        <div style="font-size: 0.8rem; color: #666;">Administrator</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-info">
                    <h3 id="totalSales">Rp 0</h3>
                    <p class="stat-label">Total Sales Today</p>
                </div>
                <div class="stat-icon">💰</div>
            </div>

            <div class="stat-card green">
                <div class="stat-info">
                    <h3 id="totalTransactions">0</h3>
                    <p class="stat-label">Transactions</p>
                </div>
                <div class="stat-icon">🛒</div>
            </div>

            <div class="stat-card purple">
                <div class="stat-info">
                    <h3 id="totalProducts">0</h3>
                    <p class="stat-label">Active Products</p>
                </div>
                <div class="stat-icon">👕</div>
            </div>

            <div class="stat-card orange">
                <div class="stat-info">
                    <h3 id="lowStock">0</h3>
                    <p class="stat-label">Low Stock Alert</p>
                </div>
                <div class="stat-icon">⚠️</div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="content-grid">
            <!-- Sales Chart -->
            <div class="chart-card">
                <div class="card-header">
                    <h3 class="card-title">Sales Overview</h3>
                    <select id="chartPeriod" style="padding: 0.5rem 1rem; border: 2px solid #e0e0e0; border-radius: 8px; cursor: pointer;">
                        <option value="7">Last 7 Days</option>
                        <option value="30">Last 30 Days</option>
                        <option value="90">Last 3 Months</option>
                    </select>
                </div>
                <div class="chart-container">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="activity-card">
                <div class="card-header">
                    <h3 class="card-title">Recent Activity</h3>
                </div>
                <div id="activityList">
                    <div class="activity-item">
                        <div class="activity-icon">🛒</div>
                        <div class="activity-content">
                            <div class="activity-title">New transaction</div>
                            <div class="activity-time">2 minutes ago</div>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">👕</div>
                        <div class="activity-content">
                            <div class="activity-title">Product updated</div>
                            <div class="activity-time">15 minutes ago</div>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">👤</div>
                        <div class="activity-content">
                            <div class="activity-title">New employee added</div>
                            <div class="activity-time">1 hour ago</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="products-table">
            <div class="table-header">
                <h3 class="card-title">Stock Alert</h3>
                <a href="{{ route('admin.products') }}" class="btn btn-primary">View All Products</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Size</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="lowStockTable">
                    <tr>
                        <td colspan="5" style="text-align: center; color: #999;">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const token = localStorage.getItem('token');
    const userData = JSON.parse(localStorage.getItem('user') || '{}');

    if (!token) {
        window.location.href = '{{ route("login") }}';
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('userName').textContent = userData.nama || 'Admin';
        loadDashboardData();
        initSalesChart();
    });

    async function loadDashboardData() {
        try {
            const response = await fetch(window.API_BASE_URL + '/dashboard/stats', {
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            
            if (data.success) {
                const stats = data.data;
                
                document.getElementById('totalSales').textContent = 
                    'Rp ' + parseInt(stats.total_sales_today || 0).toLocaleString();
                
                document.getElementById('totalTransactions').textContent = 
                    stats.total_transactions_today || 0;
                
                document.getElementById('totalProducts').textContent = 
                    stats.total_active_products || 0;
                
                document.getElementById('lowStock').textContent = 
                    stats.low_stock_count || 0;

                if (stats.low_stock_products) {
                    displayLowStock(stats.low_stock_products);
                }
            }
        } catch (error) {
            console.error('Error loading dashboard:', error);
        }
    }

    function displayLowStock(products) {
        const tbody = document.getElementById('lowStockTable');
        
        if (products.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; color: #999;">No low stock items</td></tr>';
            return;
        }

        tbody.innerHTML = products.map(p => {
            const stock = p.stok?.qty_tersedia || 0;
            const minStock = p.stok?.min_stok || 5;
            let badge = 'high';
            
            if (stock === 0) {
                badge = 'low';
            } else if (stock <= minStock) {
                badge = 'medium';
            }

            return `
                <tr>
                    <td><strong>${p.merek_kaos}</strong></td>
                    <td>${p.size}</td>
                    <td>Rp ${parseInt(p.harga_jual).toLocaleString()}</td>
                    <td>${stock}</td>
                    <td><span class="stock-badge ${badge}">${stock === 0 ? 'Out of Stock' : 'Low Stock'}</span></td>
                </tr>
            `;
        }).join('');
    }

    function initSalesChart() {
        const ctx = document.getElementById('salesChart');
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Sales',
                    data: [12, 19, 15, 25, 22, 30, 28],
                    borderColor: '#9ECAD6',
                    backgroundColor: 'rgba(158, 202, 214, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    function logout() {
        if (confirm('Yakin ingin logout?')) {
            localStorage.clear();
            window.location.href = '{{ route("login") }}';
        }
    }
</script>
@endsection
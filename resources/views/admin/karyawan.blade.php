@extends('layouts.app')

@section('title', 'Employee Management - DistroZone')

@section('styles')
<style>
    body { background: #F8F9FA; }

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
    }

    .toolbar {
        background: white;
        padding: 1.5rem;
        border-radius: 20px;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        display: flex;
        gap: 1rem;
    }

    .search-box {
        flex: 1;
        position: relative;
    }

    .search-input {
        width: 100%;
        padding: 0.875rem 1rem 0.875rem 3rem;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.2rem;
        color: #999;
    }

    .employee-table {
        background: white;
        padding: 1.5rem;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        overflow-x: auto;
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

    .role-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .role-kasir { background: #DBEAFE; color: #1E40AF; }
    .role-cs { background: #D1FAE5; color: #065F46; }

    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .status-aktif { background: #BBF7D0; color: #166534; }
    .status-nonaktif { background: #FEE2E2; color: #991B1B; }

    .action-btns {
        display: flex;
        gap: 0.5rem;
    }

    .btn-action {
        padding: 0.5rem 1rem;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 0.85rem;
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
            <li><a href="{{ route('admin.products') }}"><span>👕</span> Products</a></li>
            <li><a href="{{ route('admin.karyawan') }}" class="active"><span>👥</span> Employees</a></li>
            <li><a href="{{ route('admin.laporan') }}"><span>📈</span> Reports</a></li>
            <li><a href="{{ route('admin.settings') }}"><span>⚙️</span> Settings</a></li>
            <li><a href="#" onclick="logout()"><span>🚪</span> Logout</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="page-header">
            <div class="page-title">
                <h1>Employee Management</h1>
                <p style="color: #666;">Manage your team members</p>
            </div>
            <button class="btn btn-primary" onclick="showAddModal()">
                ➕ Add Employee
            </button>
        </div>

        <div class="toolbar">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" class="search-input" placeholder="Search employees..." id="searchInput">
            </div>
        </div>

        <div class="employee-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>NIK</th>
                        <th>Username</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="employeeTable">
                    <tr>
                        <td colspan="8" style="text-align: center; color: #999;">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>
</div>

<!-- Add/Edit Employee Modal -->
<div class="modal" id="employeeModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Add New Employee</h3>
            <button onclick="closeModal()" style="border: none; background: none; font-size: 2rem; cursor: pointer;">×</button>
        </div>
        <form id="employeeForm">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Name *</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">NIK *</label>
                    <input type="text" name="nik" class="form-control" required maxlength="20">
                </div>
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="tel" name="no_telepon" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Username *</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password *</label>
                    <input type="password" name="password" class="form-control" required minlength="6">
                </div>
                <div class="form-group">
                    <label class="form-label">Role *</label>
                    <select name="role" class="form-control" required>
                        <option value="kasir">Kasir</option>
                        <option value="cs">Customer Service</option>
                    </select>
                </div>
                <div class="form-group" style="grid-column: 1/-1;">
                    <label class="form-label">Address</label>
                    <textarea name="alamat" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <input type="hidden" name="id_karyawan" id="editEmployeeId">
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                <span id="btnSubmitText">Add Employee</span>
            </button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const token = localStorage.getItem('token');
    let employees = [];

    if (!token) {
        window.location.href = '{{ route("login") }}';
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadEmployees();
        setupSearch();
    });

    async function loadEmployees() {
        try {
            const response = await fetch(window.API_BASE_URL + '/karyawan', {
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            if (data.success) {
                employees = data.data;
                displayEmployees(employees);
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    function displayEmployees(list) {
        const tbody = document.getElementById('employeeTable');
        if (list.length === 0) {
            tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; color: #999;">No employees found</td></tr>';
            return;
        }

        tbody.innerHTML = list.map(e => `
            <tr>
                <td><strong>${e.id_karyawan}</strong></td>
                <td>${e.nama}</td>
                <td>${e.nik}</td>
                <td>${e.username}</td>
                <td>${e.no_telepon || '-'}</td>
                <td><span class="role-badge role-${e.role}">${e.role.toUpperCase()}</span></td>
                <td><span class="status-badge status-${e.status}">${e.status === 'aktif' ? 'Active' : 'Inactive'}</span></td>
                <td>
                    <div class="action-btns">
                        <button class="btn-action btn-edit" onclick='editEmployee(${JSON.stringify(e)})'>✏️ Edit</button>
                        <button class="btn-action btn-delete" onclick="deleteEmployee('${e.id_karyawan}')">🗑️ Delete</button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    function setupSearch() {
        document.getElementById('searchInput').addEventListener('input', (e) => {
            const keyword = e.target.value.toLowerCase();
            const filtered = employees.filter(emp => 
                emp.nama.toLowerCase().includes(keyword) ||
                emp.nik.includes(keyword) ||
                emp.username.toLowerCase().includes(keyword)
            );
            displayEmployees(filtered);
        });
    }

    function showAddModal() {
        document.getElementById('modalTitle').textContent = 'Add New Employee';
        document.getElementById('btnSubmitText').textContent = 'Add Employee';
        document.getElementById('employeeForm').reset();
        document.getElementById('employeeModal').classList.add('show');
    }

    function editEmployee(employee) {
        document.getElementById('modalTitle').textContent = 'Edit Employee';
        document.getElementById('btnSubmitText').textContent = 'Update Employee';
        
        const form = document.getElementById('employeeForm');
        form.nama.value = employee.nama;
        form.nik.value = employee.nik;
        form.no_telepon.value = employee.no_telepon || '';
        form.username.value = employee.username;
        form.password.value = 'unchanged';
        form.password.required = false;
        form.role.value = employee.role;
        form.alamat.value = employee.alamat || '';
        document.getElementById('editEmployeeId').value = employee.id_karyawan;
        
        document.getElementById('employeeModal').classList.add('show');
    }

    function closeModal() {
        document.getElementById('employeeModal').classList.remove('show');
    }

    function logout() {
        if (confirm('Yakin ingin logout?')) {
            localStorage.clear();
            window.location.href = '{{ route("login") }}';
        }
    }
</script>
@endsection
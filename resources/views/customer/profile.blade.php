@extends('layouts.app')

@section('title', 'My Profile - DistroZone')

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
        max-width: 900px;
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

    .profile-card {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 1.3rem;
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

    .form-control:disabled {
        background: #F8F9FA;
        color: #999;
        cursor: not-allowed;
    }

    .btn-primary {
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

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(158, 202, 214, 0.4);
    }

    .btn-primary:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .alert {
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
    }

    .alert-success {
        background: #D1FAE5;
        color: #065F46;
        border: 2px solid #10B981;
    }

    .alert-error {
        background: #FEE2E2;
        color: #991B1B;
        border: 2px solid #EF4444;
    }

    .password-hint {
        font-size: 0.85rem;
        color: #666;
        margin-top: 0.25rem;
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
            <li><a href="{{ route('customer.orders') }}">Orders</a></li>
            <li><a href="{{ route('customer.profile') }}" style="color: var(--primary);">Profile</a></li>
            <li><a href="#" onclick="logout()">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <div class="page-header">
        <h1>👤 My Profile</h1>
        <p style="color: #666; font-size: 1.1rem;">Manage your account information</p>
    </div>

    <!-- Profile Information -->
    <div class="profile-card">
        <h3 class="section-title">📝 Personal Information</h3>
        
        <div id="profileAlert" style="display: none;"></div>

        <form id="profileForm">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="nama" class="form-control" value="{{ $user['nama'] ?? '' }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ $user['email'] ?? '' }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="no_telepon" class="form-control" value="{{ $user['no_telepon'] ?? '' }}">
            </div>

            <div class="form-group">
                <label class="form-label">Address</label>
                <textarea name="alamat" class="form-control" rows="3">{{ $user['alamat'] ?? '' }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" value="{{ $user['username'] ?? '' }}" disabled>
                <p class="password-hint">Username cannot be changed</p>
            </div>

            <button type="submit" class="btn-primary" id="updateProfileBtn">
                💾 Update Profile
            </button>
        </form>
    </div>

    <!-- Change Password -->
    <div class="profile-card">
        <h3 class="section-title">🔒 Change Password</h3>
        
        <div id="passwordAlert" style="display: none;"></div>

        <form id="passwordForm">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Current Password</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>

            <div class="form-group">
                <label class="form-label">New Password</label>
                <input type="password" name="new_password" class="form-control" required minlength="6">
                <p class="password-hint">Minimum 6 characters</p>
            </div>

            <div class="form-group">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="new_password_confirmation" class="form-control" required minlength="6">
            </div>

            <button type="submit" class="btn-primary" id="updatePasswordBtn">
                🔐 Change Password
            </button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const token = localStorage.getItem('token');

    if (!token) {
        window.location.href = '{{ route("login") }}';
    }

    // Update Profile Form
    document.getElementById('profileForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const btn = document.getElementById('updateProfileBtn');
        btn.disabled = true;
        btn.textContent = 'Updating...';

        const formData = new FormData(this);
        const data = Object.fromEntries(formData);

        try {
            const response = await fetch('{{ route("customer.profile.update") }}', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(data)
            });

            if (response.redirected) {
                window.location.href = response.url;
                return;
            }

            const result = await response.json();

            if (result.success || response.ok) {
                showAlert('profileAlert', 'Profile updated successfully!', 'success');
                
                // Update session user data if available
                if (result.data) {
                    const currentUser = JSON.parse(localStorage.getItem('user') || '{}');
                    localStorage.setItem('user', JSON.stringify({...currentUser, ...result.data}));
                }
            } else {
                showAlert('profileAlert', result.message || 'Failed to update profile', 'error');
            }

        } catch (error) {
            console.error('Error:', error);
            showAlert('profileAlert', 'Connection error. Please try again.', 'error');
        } finally {
            btn.disabled = false;
            btn.textContent = '💾 Update Profile';
        }
    });

    // Change Password Form
    document.getElementById('passwordForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        
        // Check if passwords match
        if (formData.get('new_password') !== formData.get('new_password_confirmation')) {
            showAlert('passwordAlert', 'New passwords do not match!', 'error');
            return;
        }

        const btn = document.getElementById('updatePasswordBtn');
        btn.disabled = true;
        btn.textContent = 'Changing...';

        const data = Object.fromEntries(formData);

        try {
            const response = await fetch('{{ route("customer.profile.password") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(data)
            });

            if (response.redirected) {
                window.location.href = response.url;
                return;
            }

            const result = await response.json();

            if (result.success || response.ok) {
                showAlert('passwordAlert', 'Password changed successfully!', 'success');
                this.reset();
            } else {
                showAlert('passwordAlert', result.message || 'Failed to change password', 'error');
            }

        } catch (error) {
            console.error('Error:', error);
            showAlert('passwordAlert', 'Connection error. Please try again.', 'error');
        } finally {
            btn.disabled = false;
            btn.textContent = '🔐 Change Password';
        }
    });

    function showAlert(elementId, message, type) {
        const alert = document.getElementById(elementId);
        alert.className = 'alert alert-' + type;
        alert.textContent = message;
        alert.style.display = 'block';

        setTimeout(() => {
            alert.style.display = 'none';
        }, 5000);
    }

    function logout() {
        if (confirm('Yakin ingin logout?')) {
            localStorage.clear();
            window.location.href = '{{ route("login") }}';
        }
    }
</script>
@endsection
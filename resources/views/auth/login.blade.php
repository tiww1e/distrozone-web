@extends('layouts.app')

@section('title', 'Login - DistroZone')

@section('styles')
<style>
    body {
        background: linear-gradient(135deg, var(--light) 0%, var(--primary) 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .login-container {
        background: white;
        border-radius: 30px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        overflow: hidden;
        max-width: 1000px;
        width: 100%;
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .login-left {
        background: linear-gradient(135deg, var(--secondary), var(--primary));
        padding: 3rem;
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .login-left::before {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        top: -150px;
        right: -150px;
    }

    .logo-section {
        margin-bottom: 2rem;
        z-index: 1;
    }

    .logo-section h1 {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .features-list {
        list-style: none;
        margin-top: 2rem;
        z-index: 1;
    }

    .features-list li {
        padding: 0.75rem 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .features-list li::before {
        content: '✓';
        background: rgba(255,255,255,0.2);
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-right {
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-header h2 {
        font-size: 2rem;
        color: var(--dark);
        margin-bottom: 0.5rem;
    }

    .role-selector {
        display: flex;
        gap: 1rem;
        margin: 2rem 0;
        background: #f8f9fa;
        padding: 0.5rem;
        border-radius: 15px;
    }

    .role-btn {
        flex: 1;
        padding: 0.75rem;
        border: none;
        background: transparent;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        color: #666;
        transition: all 0.3s;
    }

    .role-btn.active {
        background: white;
        color: var(--primary);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
    }

    .input-wrapper {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.2rem;
    }

    .form-control {
        width: 100%;
        padding: 0.875rem 1rem 0.875rem 3rem;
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

    .form-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .btn-login {
        width: 100%;
        padding: 1rem;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-login:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(158, 202, 214, 0.4);
    }

    .btn-login:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .alert {
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        display: none;
    }

    .alert.show {
        display: block;
    }

    .alert-error {
        background: #fee;
        color: #c33;
        border: 1px solid #fcc;
    }

    .alert-success {
        background: #efe;
        color: #3c3;
        border: 1px solid #cfc;
    }

    .spinner {
        display: none;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255,255,255,0.3);
        border-top-color: white;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
        margin: 0 auto;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    @media (max-width: 768px) {
        .login-container {
            grid-template-columns: 1fr;
        }
        .features-list {
            display: none;
        }
    }
</style>
@endsection

@section('content')
<div class="login-container">
    <div class="login-left">
        <div class="logo-section">
            <h1>🛍️ DistroZone</h1>
            <p>Premium Distro T-Shirts Collection</p>
        </div>
        <ul class="features-list">
            <li>100% Original Products</li>
            <li>Fast & Secure Shipping</li>
            <li>Easy Payment Methods</li>
            <li>24/7 Customer Support</li>
        </ul>
    </div>

    <div class="login-right">
        <div class="login-header">
            <h2>Welcome Back!</h2>
            <p style="color: #666;">Login to your account</p>
        </div>

        <div class="role-selector">
            <button class="role-btn active" data-role="customer">
                👤 Customer
            </button>
            <button class="role-btn" data-role="karyawan">
                👔 Staff
            </button>
            <button class="role-btn" data-role="admin">
                👑 Admin
            </button>
        </div>

        <div class="alert alert-error" id="alertBox"></div>

        <form id="loginForm">
            @csrf
            <div class="form-group">
                <label>Username</label>
                <div class="input-wrapper">
                    <span class="input-icon">👤</span>
                    <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <span class="input-icon">🔒</span>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
            </div>

            <div class="form-footer">
                <label style="display: flex; align-items: center; gap: 0.5rem;">
                    <input type="checkbox" name="remember">
                    <span>Remember me</span>
                </label>
            </div>

            <button type="submit" class="btn-login">
                <span id="btnText">Login</span>
                <div class="spinner" id="spinner"></div>
            </button>
        </form>

        <div style="text-align: center; margin-top: 1.5rem; color: #666;">
            Don't have an account? <a href="{{ route('register') }}" style="color: var(--primary); font-weight: 600;">Sign up now</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let selectedRole = 'customer';

    // Role Selector
    document.querySelectorAll('.role-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            selectedRole = this.dataset.role;
            hideAlert();
        });
    });

    // Login Form
    document.getElementById('loginForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const credentials = {
            username: formData.get('username'),
            password: formData.get('password')
        };
        
        const btnLogin = document.querySelector('.btn-login');
        const btnText = document.getElementById('btnText');
        const spinner = document.getElementById('spinner');
        
        btnLogin.disabled = true;
        btnText.style.display = 'none';
        spinner.style.display = 'block';
        hideAlert();

        try {
            let endpoint = selectedRole === 'customer' 
                ? '/auth/customer/login' 
                : '/auth/login';

            const response = await fetch(window.API_BASE_URL + endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(credentials)
            });

            const data = await response.json();

            if (response.ok && data.success) {
                localStorage.setItem('token', data.data.token);
                localStorage.setItem('user', JSON.stringify(data.data.user));
                localStorage.setItem('role', selectedRole);

                showAlert('Login successful! Redirecting...', 'success');

                setTimeout(() => {
                    if (selectedRole === 'customer') {
                        window.location.href = '{{ route("customer.dashboard") }}';
                    } else if (data.data.user.role === 'admin') {
                        window.location.href = '{{ route("admin.dashboard") }}';
                    } else {
                        window.location.href = '{{ route("kasir.dashboard") }}';
                    }
                }, 1000);
            } else {
                showAlert(data.message || 'Login failed!', 'error');
            }
        } catch (error) {
            console.error('Login error:', error);
            showAlert('Connection error. Please try again.', 'error');
        } finally {
            btnLogin.disabled = false;
            btnText.style.display = 'block';
            spinner.style.display = 'none';
        }
    });

    function showAlert(message, type) {
        const alertBox = document.getElementById('alertBox');
        alertBox.textContent = message;
        alertBox.className = `alert alert-${type} show`;
    }

    function hideAlert() {
        document.getElementById('alertBox').classList.remove('show');
    }

    // Check if already logged in
    if (localStorage.getItem('token')) {
        const role = localStorage.getItem('role');
        if (role === 'customer') {
            window.location.href = '{{ route("customer.dashboard") }}';
        } else if (role === 'admin') {
            window.location.href = '{{ route("admin.dashboard") }}';
        } else {
            window.location.href = '{{ route("kasir.dashboard") }}';
        }
    }
</script>
@endsection
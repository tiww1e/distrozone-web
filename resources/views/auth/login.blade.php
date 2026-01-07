@extends('layouts.app')

@section('title', 'Login - DistroZone')

@section('styles')
<style>
    body {
        background: linear-gradient(135deg, #9ECAD6, #748DAE);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        padding: 2rem;
    }

    .login-wrapper {
        display: grid;
        grid-template-columns: 1fr 1fr;
        background: white;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        max-width: 1000px;
        width: 100%;
    }

    .login-left {
        background: linear-gradient(135deg, #9ECAD6, #748DAE);
        color: white;
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-logo {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .login-brand {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 1rem;
    }

    .login-tagline {
        font-size: 1.1rem;
        margin-bottom: 2rem;
        opacity: 0.95;
    }

    .feature-list {
        list-style: none;
        padding: 0;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
        font-size: 1rem;
    }

    .feature-icon {
        width: 40px;
        height: 40px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .login-right {
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-header {
        margin-bottom: 2rem;
    }

    .login-title {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        color: #2C3E50;
    }

    .login-subtitle {
        color: #666;
    }

    .role-tabs {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 2rem;
        background: #F8F9FA;
        padding: 0.5rem;
        border-radius: 12px;
    }

    .role-tab {
        flex: 1;
        padding: 0.75rem;
        border: none;
        background: transparent;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .role-tab.active {
        background: white;
        color: #9ECAD6;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .alert {
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
    }

    .alert-error {
        background: #FEE2E2;
        color: #991B1B;
        border: 2px solid #EF4444;
    }

    .alert-success {
        background: #D1FAE5;
        color: #065F46;
        border: 2px solid #10B981;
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

    .input-wrapper {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.2rem;
        color: #999;
    }

    .form-control {
        width: 100%;
        padding: 1rem 1rem 1rem 3rem;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: #9ECAD6;
        box-shadow: 0 0 0 4px rgba(158, 202, 214, 0.1);
    }

    .password-toggle {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        font-size: 1.2rem;
        color: #999;
    }

    .remember-wrapper {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
    }

    .btn-login {
        width: 100%;
        padding: 1.2rem;
        background: linear-gradient(135deg, #9ECAD6, #748DAE);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(158, 202, 214, 0.4);
    }

    .btn-login:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .divider {
        text-align: center;
        margin: 1.5rem 0;
        color: #999;
        position: relative;
    }

    .divider::before,
    .divider::after {
        content: '';
        position: absolute;
        top: 50%;
        width: 40%;
        height: 1px;
        background: #e0e0e0;
    }

    .divider::before { left: 0; }
    .divider::after { right: 0; }

    .signup-link {
        text-align: center;
        margin-top: 1.5rem;
    }

    .signup-link a {
        color: #748DAE;
        font-weight: 600;
        text-decoration: none;
    }

    .signup-link a:hover {
        text-decoration: underline;
    }

    @media (max-width: 968px) {
        .login-wrapper {
            grid-template-columns: 1fr;
        }
        .login-left {
            display: none;
        }
    }
</style>
@endsection

@section('content')
<div class="login-wrapper">
    <!-- Left Panel -->
    <div class="login-left">
        <div class="login-logo">🛍️</div>
        <div class="login-brand">DistroZone</div>
        <div class="login-tagline">Premium Distro T-Shirts Collection</div>
        
        <ul class="feature-list">
            <li class="feature-item">
                <div class="feature-icon">✓</div>
                <span>100% Original Products</span>
            </li>
            <li class="feature-item">
                <div class="feature-icon">✓</div>
                <span>Fast & Secure Shipping</span>
            </li>
            <li class="feature-item">
                <div class="feature-icon">✓</div>
                <span>Easy Payment Methods</span>
            </li>
            <li class="feature-item">
                <div class="feature-icon">✓</div>
                <span>24/7 Customer Support</span>
            </li>
        </ul>
    </div>

    <!-- Right Panel -->
    <div class="login-right">
        <div class="login-header">
            <h1 class="login-title">Welcome Back!</h1>
            <p class="login-subtitle">Login to your account</p>
        </div>

        <!-- Role Selection -->
        <div class="role-tabs">
            <button type="button" class="role-tab active" data-role="customer" onclick="selectRole('customer')">
                <span>👤</span> Customer
            </button>
            <button type="button" class="role-tab" data-role="karyawan" onclick="selectRole('karyawan')">
                <span>💼</span> Staff
            </button>
            <button type="button" class="role-tab" data-role="admin" onclick="selectRole('admin')">
                <span>👑</span> Admin
            </button>
        </div>

        <!-- Error/Success Messages -->
        @if($errors->any())
        <div class="alert alert-error">
            {{ $errors->first() }}
        </div>
        @endif

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="{{ route('login.post') }}" id="loginForm">
            @csrf
            
            <input type="hidden" name="role" id="roleInput" value="customer">

            <div class="form-group">
                <label class="form-label">Username</label>
                <div class="input-wrapper">
                    <span class="input-icon">👤</span>
                    <input type="text" name="username" class="form-control" 
                           placeholder="Enter your username" 
                           value="{{ old('username') }}" 
                           required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-wrapper">
                    <span class="input-icon">🔒</span>
                    <input type="password" name="password" class="form-control" 
                           id="passwordInput"
                           placeholder="Enter your password" 
                           required>
                    <button type="button" class="password-toggle" onclick="togglePassword()">
                        <span id="toggleIcon">👁️</span>
                    </button>
                </div>
            </div>

            <div class="remember-wrapper">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Remember me</label>
            </div>

            <button type="submit" class="btn-login" id="loginBtn">
                Login
            </button>
        </form>

        <div class="divider">or</div>

        <div class="signup-link">
            Don't have an account? <a href="{{ route('register') }}">Sign up now</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let selectedRole = 'customer';

    function selectRole(role) {
        selectedRole = role;
        document.getElementById('roleInput').value = role;
        
        // Update active tab
        document.querySelectorAll('.role-tab').forEach(tab => {
            tab.classList.remove('active');
        });
        document.querySelector(`[data-role="${role}"]`).classList.add('active');
    }

    function togglePassword() {
        const input = document.getElementById('passwordInput');
        const icon = document.getElementById('toggleIcon');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.textContent = '🙈';
        } else {
            input.type = 'password';
            icon.textContent = '👁️';
        }
    }

    document.getElementById('loginForm').addEventListener('submit', function() {
        const btn = document.getElementById('loginBtn');
        btn.disabled = true;
        btn.textContent = 'Logging in...';
    });
</script>
@endsection
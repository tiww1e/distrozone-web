@extends('layouts.app')

@section('title', 'Register - DistroZone')

@section('styles')
<style>
    body {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .register-container {
        background: white;
        padding: 3rem;
        border-radius: 30px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        width: 100%;
        max-width: 500px;
    }

    .register-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .register-logo {
        font-size: 4rem;
        margin-bottom: 1rem;
    }

    .register-title {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
    }

    .register-subtitle {
        color: #666;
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
        padding: 1rem;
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

    .password-hint {
        font-size: 0.85rem;
        color: #666;
        margin-top: 0.25rem;
    }

    .btn-register {
        width: 100%;
        padding: 1.2rem;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s;
        margin-top: 1rem;
    }

    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(158, 202, 214, 0.4);
    }

    .btn-register:disabled {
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

    .login-link {
        text-align: center;
        margin-top: 1.5rem;
    }

    .login-link a {
        color: var(--secondary);
        font-weight: 600;
        text-decoration: none;
    }

    .login-link a:hover {
        text-decoration: underline;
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

    @media (max-width: 600px) {
        .register-container {
            padding: 2rem;
        }
    }
</style>
@endsection

@section('content')
<div class="register-container">
    <div class="register-header">
        <div class="register-logo">🛍️</div>
        <h1 class="register-title">Create Account</h1>
        <p class="register-subtitle">Join DistroZone today!</p>
    </div>

    @if($errors->any())
    <div class="alert alert-error">
        {{ $errors->first('error') }}
    </div>
    @endif

    <form method="POST" action="{{ route('register.post') }}" id="registerForm">
        @csrf
        
        <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" name="nama" class="form-control" placeholder="Enter your full name" 
                   value="{{ old('nama') }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Choose a username" 
                   value="{{ old('username') }}" required>
            <p class="password-hint">This will be your login username</p>
        </div>

        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="your@email.com" 
                   value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">Phone Number</label>
            <input type="tel" name="no_telepon" class="form-control" placeholder="08123456789" 
                   value="{{ old('no_telepon') }}">
        </div>

        <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Create a password" 
                   required minlength="6">
            <p class="password-hint">Minimum 6 characters</p>
        </div>

        <div class="form-group">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" 
                   placeholder="Confirm your password" required minlength="6">
        </div>

        <button type="submit" class="btn-register" id="registerBtn">
            🚀 Create Account
        </button>
    </form>

    <div class="divider">or</div>

    <div class="login-link">
        Already have an account? <a href="{{ route('login') }}">Login here</a>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const password = document.querySelector('input[name="password"]').value;
        const confirmation = document.querySelector('input[name="password_confirmation"]').value;

        if (password !== confirmation) {
            e.preventDefault();
            alert('Passwords do not match!');
            return false;
        }

        const btn = document.getElementById('registerBtn');
        btn.disabled = true;
        btn.textContent = 'Creating account...';
    });
</script>
@endsection
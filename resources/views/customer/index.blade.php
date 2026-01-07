@extends('layouts.app')

@section('title', '🏠 Home - DistroZone')

@section('content')
@include('customer.partials._navbar')
<style>
    body {
        background: #F8F9FA;
        margin: 0;
    }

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

    .hero {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        padding: 6rem 2rem;
        text-align: center;
    }

    .hero h1 {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 1rem;
    }

    .hero p {
        font-size: 1.3rem;
        margin-bottom: 2rem;
        opacity: 0.95;
    }

    .hero-btn {
        display: inline-block;
        padding: 1.2rem 3rem;
        background: white;
        color: var(--secondary);
        text-decoration: none;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.3s;
    }

    .hero-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .features {
        padding: 5rem 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .features h2 {
        text-align: center;
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 3rem;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
    }

    .feature-card {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        text-align: center;
        transition: all 0.3s;
    }

    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.15);
    }

    .feature-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .feature-title {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .feature-desc {
        color: #666;
    }

    .cta {
        background: linear-gradient(135deg, var(--accent), var(--light));
        padding: 5rem 2rem;
        text-align: center;
    }

    .cta h2 {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 2rem;
    }

    .footer {
        background: var(--dark);
        color: white;
        padding: 2rem;
        text-align: center;
    }

    @media (max-width: 768px) {
        .hero h1 {
            font-size: 2rem;
        }
        .hero p {
            font-size: 1rem;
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
            <li><a href="{{ route('customer.dashboard') }}">Home</a></li>
            <li><a href="{{ route('customer.products') }}">Shop</a></li>
            <li><a href="{{ route('customer.orders') }}">Orders</a></li>
            <li><a href="{{ route('customer.profile') }}">Profile</a></li>
            <li><a href="#" onclick="logout()">Logout</a></li>
        </ul>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <h1>Welcome to DistroZone! 🎉</h1>
    <p>Your one-stop shop for premium distro t-shirts</p>
    <a href="{{ route('customer.products') }}" class="hero-btn">
        🛒 Start Shopping
    </a>
</section>

<!-- Features Section -->
<section class="features">
    <h2>Why Choose Us?</h2>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">👕</div>
            <div class="feature-title">Premium Quality</div>
            <div class="feature-desc">High-quality distro t-shirts from top brands</div>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🚚</div>
            <div class="feature-title">Fast Delivery</div>
            <div class="feature-desc">Quick shipping across Java with reliable couriers</div>
        </div>

        <div class="feature-card">
            <div class="feature-icon">💳</div>
            <div class="feature-title">Secure Payment</div>
            <div class="feature-desc">Multiple payment methods for your convenience</div>
        </div>

        <div class="feature-card">
            <div class="feature-icon">✨</div>
            <div class="feature-title">Latest Designs</div>
            <div class="feature-desc">Always up-to-date with the newest styles</div>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🎯</div>
            <div class="feature-title">Easy Tracking</div>
            <div class="feature-desc">Track your order status in real-time</div>
        </div>

        <div class="feature-card">
            <div class="feature-icon">💬</div>
            <div class="feature-title">Customer Support</div>
            <div class="feature-desc">Friendly support team ready to help</div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta">
    <h2>Ready to Upgrade Your Style?</h2>
    <a href="{{ route('customer.products') }}" class="hero-btn">
        Browse Collection →
    </a>
</section>

<!-- Footer -->
<footer class="footer">
    <p>© 2026 DistroZone. All rights reserved.</p>
    <p>Jln. Raya Pegangsaan Timur No.29H, Kelapa Gading, Jakarta</p>
</footer>
@endsection

@section('scripts')
<script>
    function logout() {
        if (confirm('Yakin ingin logout?')) {
            localStorage.clear();
            window.location.href = '{{ route("login") }}';
        }
    }
</script>
@endsection
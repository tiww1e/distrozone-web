@extends('layouts.app')

@section('title', 'DistroZone - Premium Distro T-Shirts')

@section('styles')
<style>
    /* Navbar */
    .navbar {
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 1000;
        transition: all 0.3s;
        background: transparent;
    }

    .navbar.scrolled {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .nav-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 1.2rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo {
        font-size: 1.8rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .nav-links {
        display: flex;
        gap: 2rem;
        list-style: none;
        align-items: center;
    }

    .nav-links a {
        text-decoration: none;
        color: var(--dark);
        font-weight: 500;
        transition: color 0.3s;
    }

    .nav-links a:hover {
        color: var(--primary);
    }

    /* Hero Section */
    .hero {
        min-height: 100vh;
        background: linear-gradient(135deg, var(--light) 0%, #F8F9FA 100%);
        display: flex;
        align-items: center;
        padding-top: 80px;
        position: relative;
        overflow: hidden;
    }

    .hero::before {
        content: '';
        position: absolute;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, var(--accent) 0%, transparent 70%);
        top: -200px;
        right: -200px;
        opacity: 0.3;
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(5deg); }
    }

    .hero-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: center;
    }

    .hero-content h1 {
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 1.5rem;
        background: linear-gradient(135deg, var(--secondary), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-content p {
        font-size: 1.2rem;
        color: #666;
        margin-bottom: 2rem;
        line-height: 1.8;
    }

    .hero-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .btn-outline {
        border: 2px solid var(--primary);
        color: var(--primary);
        background: transparent;
    }

    .btn-outline:hover {
        background: var(--primary);
        color: white;
    }

    .status-badges {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .status-badge {
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        background: white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10B981;
        animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    .product-showcase {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    .product-card-mini {
        background: white;
        padding: 1.5rem;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        transition: all 0.3s;
        text-align: center;
    }

    .product-card-mini:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }

    .product-emoji {
        font-size: 4rem;
        margin-bottom: 1rem;
    }

    .product-price {
        color: var(--primary);
        font-weight: 700;
        font-size: 1.1rem;
    }

    /* Features Section */
    .features {
        padding: 6rem 2rem;
        background: white;
    }

    .section-header {
        text-align: center;
        margin-bottom: 4rem;
    }

    .section-header h2 {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 1rem;
    }

    .features-grid {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
    }

    .feature-card {
        background: #F8F9FA;
        padding: 2.5rem;
        border-radius: 20px;
        text-align: center;
        transition: all 0.3s;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(158, 202, 214, 0.2);
    }

    .feature-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    /* Footer */
    footer {
        background: var(--dark);
        color: white;
        text-align: center;
        padding: 2rem;
    }

    @media (max-width: 768px) {
        .hero-container {
            grid-template-columns: 1fr;
        }
        .hero-content h1 {
            font-size: 2.5rem;
        }
    }
</style>
@endsection

@section('content')
<!-- Navbar -->
<nav class="navbar" id="navbar">
    <div class="nav-container">
        <div class="logo">
            🛍️ DistroZone
        </div>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#features">Features</a></li>
            <li><a href="#products">Products</a></li>
        </ul>
        <div style="display: flex; gap: 1rem;">
            <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
            <a href="{{ route('register') }}" class="btn btn-primary">Sign Up</a>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero" id="home">
    <div class="hero-container">
        <div class="hero-content">
            <h1>Premium Distro T-Shirts for Your Style</h1>
            <p>Koleksi kaos distro original dari brand ternama dengan kualitas premium. Belanja online & offline dengan mudah!</p>
            <div class="hero-buttons">
                <a href="{{ route('login') }}" class="btn btn-primary">Shop Now</a>
                <a href="#features" class="btn btn-outline">Learn More</a>
            </div>
            <div class="status-badges">
                <div class="status-badge">
                    <div class="status-dot"></div>
                    <span>🏪 Toko Buka</span>
                </div>
                <div class="status-badge">
                    <div class="status-dot"></div>
                    <span>🌐 Online Store Open</span>
                </div>
            </div>
        </div>
        <div class="hero-image">
            <div class="product-showcase">
                <div class="product-card-mini">
                    <div class="product-emoji">🎽</div>
                    <h4>Volcom</h4>
                    <div class="product-price">Rp 150K</div>
                </div>
                <div class="product-card-mini">
                    <div class="product-emoji">👕</div>
                    <h4>Ripcurl</h4>
                    <div class="product-price">Rp 135K</div>
                </div>
                <div class="product-card-mini">
                    <div class="product-emoji">🎽</div>
                    <h4>Billabong</h4>
                    <div class="product-price">Rp 175K</div>
                </div>
                <div class="product-card-mini">
                    <div class="product-emoji">👕</div>
                    <h4>Quiksilver</h4>
                    <div class="product-price">Rp 145K</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features" id="features">
    <div class="section-header">
        <h2>Why Choose DistroZone?</h2>
        <p>Pengalaman belanja terbaik dengan jaminan kualitas</p>
    </div>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">🛡️</div>
            <h3>100% Original</h3>
            <p>Semua produk dijamin original dari brand resmi</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🚚</div>
            <h3>Fast Shipping</h3>
            <p>Pengiriman cepat ke seluruh Jawa</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">⭐</div>
            <h3>Premium Quality</h3>
            <p>Bahan cotton berkualitas tinggi</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">💳</div>
            <h3>Secure Payment</h3>
            <p>Berbagai metode pembayaran aman</p>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <p>&copy; 2024 DistroZone. All rights reserved. Made with ❤️</p>
</footer>
@endsection

@section('scripts')
<script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
</script>
@endsection
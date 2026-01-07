<!-- Customer Navbar Component -->
<style>
    .customer-navbar {
        position: sticky;
        top: 0;
        z-index: 999;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        padding: 1rem 0;
    }

    .navbar-content {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .navbar-logo {
        font-size: 1.8rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        cursor: pointer;
        text-decoration: none;
    }

    .navbar-menu {
        display: flex;
        gap: 2rem;
        align-items: center;
        list-style: none;
    }

    .navbar-menu a {
        text-decoration: none;
        color: var(--dark);
        font-weight: 500;
        transition: all 0.3s;
        position: relative;
        padding: 0.5rem 0;
    }

    .navbar-menu a:hover {
        color: var(--primary);
        transform: translateY(-2px);
    }

    .navbar-menu a.active {
        color: var(--primary);
    }

    .navbar-menu a.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: var(--primary);
        border-radius: 2px;
    }

    .navbar-cart {
        position: relative;
        cursor: pointer;
        font-size: 1.5rem;
        transition: transform 0.3s;
    }

    .navbar-cart:hover {
        transform: scale(1.1);
    }

    .navbar-cart-badge {
        position: absolute;
        top: -8px;
        right: -8px;
        background: var(--danger);
        color: white;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: 700;
        border: 2px solid white;
    }

    .navbar-user {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: var(--light);
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .navbar-user:hover {
        background: var(--accent);
    }

    .navbar-user-avatar {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .navbar-user-name {
        font-weight: 600;
        max-width: 120px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Mobile Menu Toggle */
    .navbar-toggle {
        display: none;
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: var(--dark);
    }

    @media (max-width: 768px) {
        .navbar-menu {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            flex-direction: column;
            padding: 1rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            display: none;
        }

        .navbar-menu.show {
            display: flex;
        }

        .navbar-toggle {
            display: block;
        }

        .navbar-user-name {
            display: none;
        }
    }
</style>

<nav class="customer-navbar">
    <div class="navbar-content">
        <a href="{{ route('customer.index') }}" class="navbar-logo">🛍️ DistroZone</a>
        
        <button class="navbar-toggle" onclick="toggleMobileMenu()">☰</button>
        
        <ul class="navbar-menu" id="navbarMenu">
            <li>
                <a href="{{ route('customer.index') }}" 
                   class="{{ request()->routeIs('customer.index') ? 'active' : '' }}">
                    🏠 Home
                </a>
            </li>
            <li>
                <a href="{{ route('customer.products') }}" 
                   class="{{ request()->routeIs('customer.products') ? 'active' : '' }}">
                    👕 Products
                </a>
            </li>
            <li>
                <a href="{{ route('customer.orders') }}" 
                   class="{{ request()->routeIs('customer.orders*') ? 'active' : '' }}">
                    📦 Orders
                </a>
            </li>
            <li>
                <a href="{{ route('customer.cart') }}" class="navbar-cart">
                    🛒
                    <span class="navbar-cart-badge" id="navCartBadge">0</span>
                </a>
            </li>
            <li>
                <div class="navbar-user" onclick="toggleUserMenu()">
                    <div class="navbar-user-avatar">
                        {{ strtoupper(substr(session('user.nama', 'U'), 0, 1)) }}
                    </div>
                    <span class="navbar-user-name">{{ session('user.nama', 'User') }}</span>
                </div>
                
                <!-- User Dropdown Menu -->
                <div id="userDropdown" style="display: none; position: absolute; top: 100%; right: 0; background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.15); padding: 1rem; min-width: 200px; margin-top: 0.5rem;">
                    <div style="padding: 0.75rem 1rem; border-bottom: 2px solid #f0f0f0; margin-bottom: 0.5rem;">
                        <div style="font-weight: 700; font-size: 1.1rem;">{{ session('user.nama', 'User') }}</div>
                        <div style="font-size: 0.85rem; color: #999;">{{ session('user.email', '') }}</div>
                    </div>
                    <a href="{{ route('customer.profile') }}" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1rem; text-decoration: none; color: var(--dark); border-radius: 8px; transition: background 0.2s;">
                        👤 My Profile
                    </a>
                    <a href="{{ route('customer.orders') }}" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1rem; text-decoration: none; color: var(--dark); border-radius: 8px; transition: background 0.2s;">
                        📦 My Orders
                    </a>
                    <hr style="margin: 0.5rem 0; border: none; border-top: 1px solid #f0f0f0;">
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" style="width: 100%; display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1rem; background: none; border: none; text-align: left; cursor: pointer; color: var(--danger); font-weight: 600; border-radius: 8px; transition: background 0.2s;">
                            🚪 Logout
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </div>
</nav>

<script>
    // Load cart count on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadNavCartCount();
    });

    // Load cart count
    async function loadNavCartCount() {
        try {
            const response = await fetch('{{ route('customer.cart.get') }}', {
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            if (data.success) {
                document.getElementById('navCartBadge').textContent = data.cart_count || 0;
            }
        } catch (error) {
            console.error('Failed to load cart count:', error);
        }
    }

    // Update cart badge (can be called from other pages)
    window.updateNavCartBadge = function(count) {
        document.getElementById('navCartBadge').textContent = count;
    }

    // Toggle user dropdown menu
    let userMenuOpen = false;
    function toggleUserMenu() {
        const dropdown = document.getElementById('userDropdown');
        userMenuOpen = !userMenuOpen;
        dropdown.style.display = userMenuOpen ? 'block' : 'none';
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('userDropdown');
        const userBtn = document.querySelector('.navbar-user');
        
        if (userMenuOpen && !userBtn.contains(event.target) && !dropdown.contains(event.target)) {
            userMenuOpen = false;
            dropdown.style.display = 'none';
        }
    });

    // Toggle mobile menu
    function toggleMobileMenu() {
        const menu = document.getElementById('navbarMenu');
        menu.classList.toggle('show');
    }

    // Hover effects for dropdown items
    document.querySelectorAll('#userDropdown a, #userDropdown button').forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.background = 'var(--light)';
        });
        item.addEventListener('mouseleave', function() {
            this.style.background = 'transparent';
        });
    });
</script>
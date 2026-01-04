<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DistroZone - Premium Distro T-Shirts')</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite(['resources/css/app.css'])
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #9ECAD6;
            --secondary: #748DAE;
            --accent: #F5CBCB;
            --light: #FFEAEA;
            --dark: #2C3E50;
            --success: #10B981;
            --danger: #EF4444;
            --warning: #F59E0B;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #F8F9FA;
            color: var(--dark);
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--secondary);
        }

        /* Utility Classes */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(158, 202, 214, 0.4);
        }

        .card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }

        @yield('styles')
    </style>
</head>
<body>
    @yield('content')

    <!-- Scripts -->
    <script>
        // Global API Configuration
        window.API_BASE_URL = '{{ env('API_BASE_URL', 'http://127.0.0.1:8000/api') }}';
        window.APP_URL = '{{ env('APP_URL', 'http://127.0.0.1:8000') }}';
        
        // CSRF Token for AJAX
        window.csrfToken = '{{ csrf_token() }}';
        
        // User Data (if logged in)
        window.userData = @json(session('user', []));
        window.userRole = '{{ session('role', '') }}';
    </script>
    
    @vite(['resources/js/app.js'])
    
    @yield('scripts')
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PawConnect</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="preload" as="image" href="{{ asset('images/car_1.jpg') }}">
    <link rel="preload" as="image" href="{{ asset('images/car_2.jpg') }}">
    <link rel="preload" as="image" href="{{ asset('images/car_3.jpg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100">

    <!-- ===== NAVBAR (User Side) ===== -->
    <header class="navbar">
        <div class="logo">
            <a href="{{ url('/home') }}" class="logo-link" aria-label="PawConnect Home">
                <img src="{{ asset('images/PET_logo.png') }}" alt="PawConnect Logo" class="logo-img">
                <span class="logo-text">PawConnect</span>
            </a>
        </div>

        <nav class="nav-links" aria-label="Primary">
            <a href="{{ url('/home') }}">Home</a>
            <a href="{{ route('pets.index') }}">Pets</a>
            <a href="{{ url('/about') }}">About</a>

            {{-- If guest (not logged in) --}}
            @guest
                <a href="{{ route('login') }}" class="btn btn--ghost">Login</a>
                <a href="{{ route('register') }}" class="btn btn--primary">Register</a>
            @endguest

            {{-- If logged in --}}
            @auth
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
                @endif

                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn--ghost">Logout</button>
                </form>
            @endauth
        </nav>

        <button class="menu-icon" id="menuToggle" aria-label="Open Menu" aria-expanded="false">☰</button>
    </header>

    <!-- ===== CONTENT ===== -->
    <main class="p-6">
        @yield('content')
    </main>

    <!-- ===== FOOTER (optional) ===== -->
    <footer class="site-footer">
        <div class="footer-top">
            <div class="footer-brand">
                <img src="{{ asset('images/PET_logo.png') }}" alt="PawConnect Logo" class="logo-img" />
                <p>Helping pets find loving homes with the support of our partner shelters.</p>
            </div>

            <nav class="footer-links" aria-label="Footer">
                <a href="{{ url('/about') }}">About</a>
                <a href="{{ url('/contact') }}">Contact</a>
                <a href="{{ url('/privacy') }}">Privacy</a>
                <a href="{{ url('/pets') }}">Browse Pets</a>
            </nav>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2025 PawConnect. All rights reserved.</p>
        </div>
    </footer>

    <!-- ===== SCRIPTS ===== -->
    <script>
        // Mobile nav toggle
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.querySelector('.nav-links');
        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
                menuToggle.setAttribute('aria-expanded', String(!expanded));
                navLinks.classList.toggle('show');
            });
        }
    </script>

    @livewireScripts
</body>
</html>

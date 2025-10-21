<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PawConnect')</title>
    <link rel="stylesheet" href="{{ asset('css/navigation.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    @livewireStyles
    @stack('styles')
</head>
<body>
    <!-- ===== NAVBAR ===== -->
    <header class="navbar">
        <div class="logo">
            <a href="{{ url('/') }}" class="logo-link" aria-label="PawConnect Home">
                <img src="{{ asset('images/PET_logo.png') }}" alt="PawConnect Logo" class="logo-img">
                <span class="logo-text">PawConnect</span>
            </a>
        </div>

        <nav class="nav-links" aria-label="Primary">
            <x-nav-link href="{{ url('/') }}">Home</x-nav-link>
            <x-nav-link href="{{ route('pets.index') }}">Pets</x-nav-link>
            <x-nav-link href="{{ url('/about') }}">About</x-nav-link>

            {{-- If guest (not logged in) --}}
            @guest
                <x-button variant="outline" size="medium" href="{{ route('login') }}">Login</x-button>
                <x-button variant="outline" size="medium" href="{{ route('register') }}">Register</x-button>
            @endguest

            {{-- If logged in --}}
            @auth
                @if(Auth::user()->role === 'admin')
                    <x-button variant="ghost" size="medium" href="{{ route('admin.dashboard') }}">Admin Dashboard</x-button>
                @endif
                <x-button variant="ghost" size="medium" href="{{ route('adoption.index') }}">My Adoptions</x-button>

                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <x-button variant="ghost" size="medium" type="submit">Logout</x-button>
                </form>
            @endauth
        </nav>

        <button class="menu-icon" id="menuToggle" aria-label="Open Menu" aria-expanded="false">☰</button>
    </header>

    <!-- ===== MAIN CONTENT ===== -->
    <main>
        {{ $slot }}
    </main>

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
    @stack('scripts')
</body>
</html>

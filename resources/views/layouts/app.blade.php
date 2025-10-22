<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PawConnect')</title>
    <link rel="stylesheet" href="{{ asset('css/navigation.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <link rel="preload" as="image" href="{{ asset('images/car_1.jpg') }}">
    <link rel="preload" as="image" href="{{ asset('images/car_2.jpg') }}">
    <link rel="preload" as="image" href="{{ asset('images/car_3.jpg') }}">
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
            <a href="{{ url('/') }}">Home</a>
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
                    <a href="{{ route('admin.dashboard') }}" class="btn btn--ghost">Admin Dashboard</a>
                @else
                    <a href="{{ route('adoption.index') }}" class="btn btn--ghost">My Adoptions</a>
                @endif

                <button type="button" class="btn btn--ghost" onclick="openLogoutModal()">Logout</button>
            @endauth
        </nav>

        <button class="menu-icon" id="menuToggle" aria-label="Open Menu" aria-expanded="false">☰</button>
    </header>

    <!-- ===== MAIN CONTENT ===== -->
    <main>
        @yield('content')
    </main>

    <!-- ===== FOOTER ===== -->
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

            <form class="newsletter" onsubmit="event.preventDefault(); alert('Thanks for subscribing!')">
                <label for="email" class="newsletter-label">Get updates & events</label>
                <div class="newsletter-row">
                    <input id="email" type="email" placeholder="Your email address" required aria-label="Email address">
                    <button class="btn btn--gold" type="submit">Subscribe</button>
                </div>
            </form>
        </div>

        <div class="footer-bottom">
            <div class="socials" aria-label="Social media">
                <a href="#" aria-label="Facebook"></a>
                <a href="#" aria-label="Instagram"></a>
                <a href="#" aria-label="Twitter / X"></a>
            </div>
            <p>&copy; 2025 PawConnect. All rights reserved.</p>
        </div>
    </footer>

    <!-- ===== LOGOUT CONFIRMATION MODAL ===== -->
    <div id="logoutModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Confirm Logout</h2>
                <span class="close" onclick="closeLogoutModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="logout-content">
                    <div class="logout-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#d6ad42" stroke-width="2">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16,17 21,12 16,7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                    </div>
                    <h3>Are you sure you want to logout?</h3>
                    <p>You'll need to sign in again to access your account and adoption history.</p>
                </div>
                <div class="modal-actions">
                    <button type="button" onclick="closeLogoutModal()" class="btn btn--secondary">Cancel</button>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn--primary">Yes, Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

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

        // Logout Modal Functions
        function openLogoutModal() {
            const modal = document.getElementById('logoutModal');
            if (modal) {
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden'; // Prevent background scrolling
            }
        }

        function closeLogoutModal() {
            const modal = document.getElementById('logoutModal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto'; // Restore scrolling
            }
        }

        // Close modal when clicking outside of it
        window.onclick = function(event) {
            const logoutModal = document.getElementById('logoutModal');
            if (event.target === logoutModal) {
                closeLogoutModal();
            }
        }
    </script>
    @livewireScripts
    @stack('scripts')
</body>
</html>
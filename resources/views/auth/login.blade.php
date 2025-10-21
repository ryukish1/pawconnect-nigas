<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PawConnect - Login</title>
    <link rel="stylesheet" href="{{ asset('css/navigation.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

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
        
        {{-- Guest links --}}
        @guest
            <a href="{{ route('login') }}" class="btn btn--ghost">Login</a>
            <a href="{{ route('register') }}" class="btn btn--primary">Register</a>
        @endguest

        {{-- Logged in links --}}
        @auth
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="btn btn--ghost">Admin Dashboard</a>
            @endif
            <a href="{{ route('adoption.index') }}" class="btn btn--ghost">My Adoptions</a>

            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn--ghost">Logout</button>
            </form>
        @endauth
    </nav>

    <button class="menu-icon" id="menuToggle" aria-label="Open Menu" aria-expanded="false">☰</button>
</header>

<main class="login-container">
    <div class="login-left">
        <h1>Paws up if<br>you're ready to<br>adopt your new<br>best fur-iends!</h1>
    </div>

    <div class="login-right">
        <div class="login-card">
            <h2>Login</h2>

            {{-- Show success alert after registration --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Show validation errors --}}
            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Login Form -->
            <form id="loginForm" method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="input-group">
                    <input type="email" id="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                </div>

                <!-- Password with Toggle Eye -->
                <div class="input-group" style="position: relative;">
                    <input type="password" id="password" name="password" placeholder="Password" required minlength="8">
                    <img src="{{ asset('images/passeyeicon.png') }}" alt="Show/Hide Password" 
                         id="togglePassword" 
                         style="width: 20px; height: 20px; position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                </div>

                <a href="#" id="forgotLink" class="forgot">Forgot Password?</a>
                <button type="submit" class="login-btn">Login</button>
            </form>
            <div class="divider">or</div>
            <button class="google-btn" id="googleBtn">
                <img src="{{ asset('images/google.png') }}" alt="Google Logo" style="width:20px; height:20px; vertical-align:middle; margin-right:8px;">
                Continue with Google
            </button>
            <p class="signup">Don't have an account? <a href="{{ route('register') }}">Sign Up</a></p>
        </div>
    </div>
</main>

<!-- 🔹 Reusable Modal -->
<div id="successModal" class="modal">
    <div class="modal-content">
        <h3 id="modalTitle">Login Successful!</h3>
        <p id="modalMessage">Welcome to PawConnect!</p>
        <button class="ok-btn" id="closeBtn">OK</button>
    </div>
</div>

<!-- 🔹 Forgot Password Modal -->
<div id="forgotModal" class="modal">
    <div class="modal-content">
        <h3>Forgot Password</h3>
        <p>Enter your email to reset your password:</p>
        <form id="forgotForm">
            <input type="email" id="forgotEmail" placeholder="Enter your email" required>
            <br><br>
            <button type="submit" class="send-btn" id="sendBtn">Send Reset Link</button>
            <button type="button" class="cancel-btn" id="cancelForgot">Cancel</button>
        </form>
    </div>
</div>

<script>
    const loginForm = document.getElementById("loginForm");
    const successModal = document.getElementById("successModal");
    const closeBtn = document.getElementById("closeBtn");
    const modalTitle = document.getElementById("modalTitle");
    const modalMessage = document.getElementById("modalMessage");

    const forgotLink = document.getElementById("forgotLink");
    const forgotModal = document.getElementById("forgotModal");
    const cancelForgot = document.getElementById("cancelForgot");
    const forgotForm = document.getElementById("forgotForm");

    const googleBtn = document.getElementById("googleBtn");

    let modalType = ""; // track kung login, forgot password, o google login

    // 🔹 Login form handling
    loginForm.addEventListener("submit", function(e) {
        e.preventDefault();
        const email = document.getElementById("email").value.trim();
        const password = document.getElementById("password").value.trim();

        if (email && password.length >= 8) {
            // Submit the form if validation passes
            this.submit();
        }
    });

    // 🔹 Google Login
    googleBtn.addEventListener("click", () => {
        modalType = "google";
        modalTitle.textContent = "Google Login Successful!";
        modalMessage.textContent = "You've signed in with your Google account.";
        successModal.style.display = "block";
    });

    // 🔹 OK Button behavior
    closeBtn.addEventListener("click", () => {
        closeBtn.classList.add("clicked");
        setTimeout(() => {
            successModal.style.display = "none";

            if (modalType === "login" || modalType === "google") {
                window.location.href = "{{ url('/home') }}"; // redirect if login or google success
            }
        }, 400);
    });

    // 🔹 Forgot Password handling
    forgotLink.addEventListener("click", (e) => {
        e.preventDefault();
        forgotModal.style.display = "block";
    });

    cancelForgot.addEventListener("click", () => {
        forgotModal.style.display = "none";
    });

    // 🔹 Forgot Password submit
    forgotForm.addEventListener("submit", (e) => {
        e.preventDefault();
        const forgotEmail = document.getElementById("forgotEmail").value.trim();

        if (forgotEmail) {
            modalType = "forgot";
            modalTitle.textContent = "Reset Link Sent!";
            modalMessage.textContent = "We've sent a reset link to " + forgotEmail + ". Please check your inbox.";
            successModal.style.display = "block";
            forgotModal.style.display = "none";
        }
    });

    // 🔹 Close modal if clicked outside    
    window.onclick = function(event) {
        if (event.target === successModal) {
            successModal.style.display = "none";
        }
        if (event.target === forgotModal) {
            forgotModal.style.display = "none";
        }
    }

    // 🔹 Toggle Show/Hide Password
    const togglePassword = document.getElementById("togglePassword");
    const passwordField = document.getElementById("password");

    togglePassword.addEventListener("click", () => {
        if (passwordField.type === "password") {
            passwordField.type = "text";
            togglePassword.src = "{{ asset('images/passeyeiconopen.png') }}"; // icon kapag visible
        } else {
            passwordField.type = "password";
            togglePassword.src = "{{ asset('images/passeyeicon.png') }}"; // icon kapag hidden
        }
    });

    // 🔹 Mobile nav toggle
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
</body>
</html>

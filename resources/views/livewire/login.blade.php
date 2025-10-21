@push('styles')
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endpush

<div>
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
            <form wire:submit="login">
                <input type="email" wire:model="email" placeholder="Email" required>
                @error('email') <span class="error">{{ $message }}</span> @enderror

                <!-- Password with Toggle Eye -->
                <div style="position: relative;">
                    <input type="password" wire:model="password" placeholder="Password" required minlength="8" id="password">
                    <img src="{{ asset('images/passeyeicon.png') }}" alt="Show/Hide Password" 
                         id="togglePassword" 
                         style="width: 20px; height: 20px; position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                </div>
                @error('password') <span class="error">{{ $message }}</span> @enderror

                <a href="#" id="forgotLink" class="forgot">Forgot Password?</a>
                <x-button variant="primary" size="medium" type="submit" class="w-full">Login</x-button>
            </form>
            <div class="divider">or</div>
            <x-button variant="secondary" size="medium" class="w-full" id="googleBtn">
                <img src="{{ asset('images/google.png') }}" alt="Google Logo" style="width:20px; height:20px; vertical-align:middle; margin-right:8px;">
                Continue with Google
            </x-button>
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

</script>
</div>

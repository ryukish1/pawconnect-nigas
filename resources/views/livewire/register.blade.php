@push('styles')
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endpush


<div>
<main class="signup-container">
    <div class="signup-left">
        <h1>Paws up if<br>you're ready to<br>adopt your new<br>best fur-iends!</h1>
    </div>
    <div class="signup-card">
        <h2>Sign Up</h2>
        
        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form wire:submit="register">
            <div class="form-row">
                <input type="text" placeholder="First Name" wire:model="first_name" required>
                @error('first_name') <span class="error">{{ $message }}</span> @enderror
                <input type="text" placeholder="Last Name" wire:model="last_name" required>
                @error('last_name') <span class="error">{{ $message }}</span> @enderror
            </div>

            <!-- Address Section -->
            <div class="form-row">
                <select wire:model.live="region" required>
                    <option value="" disabled selected>Select Region</option>
                    <option value="130000000">National Capital Region</option>
                    <option value="010000000">Ilocos Region</option>
                    <option value="020000000">Cagayan Valley</option>
                    <option value="030000000">Central Luzon</option>
                    <option value="040000000">CALABARZON</option>
                    <option value="050000000">MIMAROPA</option>
                    <option value="060000000">Bicol Region</option>
                    <option value="070000000">Western Visayas</option>
                    <option value="080000000">Central Visayas</option>
                    <option value="090000000">Eastern Visayas</option>
                    <option value="100000000">Zamboanga Peninsula</option>
                    <option value="110000000">Northern Mindanao</option>
                    <option value="120000000">Davao Region</option>
                    <option value="130000000">SOCCSKSARGEN</option>
                    <option value="140000000">Caraga</option>
                    <option value="150000000">Bangsamoro Autonomous Region in Muslim Mindanao</option>
                    <option value="160000000">Cordillera Administrative Region</option>
                </select>
                @error('region') <span class="error">{{ $message }}</span> @enderror
                <select wire:model.live="city" required wire:ignore.self>
                    <option value="" disabled selected>Select City</option>
                    @foreach($cities as $city)
                        <option value="{{ $city['code'] }}">{{ $city['name'] }}</option>
                    @endforeach
                </select>
                @error('city') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-row barangay">
                <select wire:model.live="barangay" required wire:ignore.self>
                    <option value="" disabled selected>Select Barangay</option>
                    @foreach($barangays as $barangay)
                        <option value="{{ $barangay['code'] }}">{{ $barangay['name'] }}</option>
                    @endforeach
                </select>
                @error('barangay') <span class="error">{{ $message }}</span> @enderror
            </div>

            <!-- ✅ Contact Number -->
            <div class="form-row">
                <input type="tel" 
                      placeholder="09123456789" 
                      wire:model="phone" 
                      maxlength="11"
                      pattern="^09[0-9]{9}$" 
                      required 
                      title="Enter a valid 11-digit PH number starting with 09">
                @error('phone') <span class="error">{{ $message }}</span> @enderror
            </div>

            <input type="email" placeholder="Email" wire:model="email" required>
            @error('email') <span class="error">{{ $message }}</span> @enderror
            
            <!-- Password with Toggle Eye -->
            <div class="password-row" style="position: relative;">
                <input type="password" id="password" placeholder="Password" wire:model="password" minlength="8" required>
                <img src="{{ asset('images/passeyeicon.png') }}" alt="Show/Hide Password" 
                     id="togglePassword" 
                     style="width: 20px; height: 20px; position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                @error('password') <span class="error">{{ $message }}</span> @enderror
            </div>
            
            <!-- Confirm Password with Toggle Eye -->
            <div class="password-row" style="position: relative;">
                <input type="password" id="confirmPassword" placeholder="Confirm Password" wire:model="password_confirmation" minlength="8" required>
                <img src="{{ asset('images/passeyeicon.png') }}" alt="Show/Hide Password" 
                     id="toggleConfirmPassword" 
                     style="width: 20px; height: 20px; position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                @error('password_confirmation') <span class="error">{{ $message }}</span> @enderror
            </div>
            
            <x-button variant="primary" size="medium" type="submit" class="w-full">Sign Up</x-button>
            <p class="login-link">I already have an account. <a href="{{ route('login') }}">Login</a></p>
        </form>
    </div>
</main>

<!-- ✅ Success Modal -->
<div class="modal" id="successModal">
  <div class="modal-content">
    <h2>Sign Up Successful!</h2>
    <p>Welcome to PawConnect! You can now log in to your account.</p>
    <button id="closeModal">OK</button>
  </div>
</div>

<script>
  const signupForm = document.getElementById("signupForm");
  const successModal = document.getElementById("successModal");
  const closeModal = document.getElementById("closeModal");

  // ✅ Password validation
  const password = document.getElementById("password");
  const confirmPassword = document.getElementById("confirmPassword");

  function validatePasswords() {
    if (confirmPassword.value && password.value !== confirmPassword.value) {
      confirmPassword.setCustomValidity("Passwords do not match");
      confirmPassword.classList.add("error-border");
      confirmPassword.classList.remove("success-border");
    } else if (confirmPassword.value) {
      confirmPassword.setCustomValidity("");
      confirmPassword.classList.add("success-border");
      confirmPassword.classList.remove("error-border");
    } else {
      confirmPassword.setCustomValidity("");
      confirmPassword.classList.remove("error-border", "success-border");
    }
  }

  password.addEventListener("input", validatePasswords);
  confirmPassword.addEventListener("input", validatePasswords);

  closeModal.addEventListener("click", () => {
    successModal.style.display = "none";
    window.location.href = "{{ route('login') }}";
  });

  // ✅ Toggle Show/Hide Password
  const togglePassword = document.getElementById("togglePassword");
  const toggleConfirmPassword = document.getElementById("toggleConfirmPassword");

  togglePassword.addEventListener("click", () => {
    if (password.type === "password") {
      password.type = "text";
      togglePassword.src = "{{ asset('images/passeyeiconopen.png') }}";
    } else {
      password.type = "password";
      togglePassword.src = "{{ asset('images/passeyeicon.png') }}";
    }
  });

  toggleConfirmPassword.addEventListener("click", () => {
    if (confirmPassword.type === "password") {
      confirmPassword.type = "text";
      toggleConfirmPassword.src = "{{ asset('images/passeyeiconopen.png') }}";
    } else {
      confirmPassword.type = "password";
      toggleConfirmPassword.src = "{{ asset('images/passeyeicon.png') }}";
    }
  });

  // ✅ Phone number validation: only digits, max 11, must start with 09
  const phoneInput = document.querySelector('input[wire\\:model="phone"]');

  phoneInput.addEventListener('input', function () {
    this.value = this.value.replace(/\D/g, ''); 
    if (this.value.length > 11) {
      this.value = this.value.slice(0, 11);
    }
    this.setCustomValidity('');
  });

  phoneInput.addEventListener('blur', function () {
    if (!/^09\d{9}$/.test(this.value)) {
      this.setCustomValidity("Phone must be 11 digits and start with 09 (e.g., 09123456789)");
    } else {
      this.setCustomValidity('');
    }
  });

</script>
</div>

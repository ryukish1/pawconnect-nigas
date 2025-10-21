<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PawConnect - Sign Up</title>
    <link rel="stylesheet" href="{{ asset('css/navigation.css') }}">
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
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
        
        <form id="signupForm" method="POST" action="{{ route('register.post') }}">
            @csrf
            <div class="form-row">
                <input type="text" placeholder="First Name" name="first_name" value="{{ old('first_name') }}" required>
                <input type="text" placeholder="Last Name" name="last_name" value="{{ old('last_name') }}" required>
            </div>

            <!-- Address Section -->
            <div class="form-row">
                <select id="regionSelect" name="region" required>
                    <option value="" disabled selected>Select Region</option>
                </select>
                <select id="citySelect" name="city" disabled required>
                    <option value="" disabled selected>Select City</option>
                </select>
            </div>

            <div class="form-row barangay">
                <select id="barangaySelect" name="barangay" disabled required>
                    <option value="" disabled selected>Select Barangay</option>
                </select>
            </div>

            <!-- ✅ Contact Number -->
            <div class="form-row">
                <input type="tel" 
                      placeholder="09123456789" 
                      name="phone" 
                      maxlength="11"
                      pattern="^09[0-9]{9}$" 
                      value="{{ old('phone') }}" 
                      required 
                      title="Enter a valid 11-digit PH number starting with 09">
            </div>

            <input type="email" placeholder="Email" name="email" value="{{ old('email') }}" required>
            
            <!-- Password with Toggle Eye -->
            <div class="password-row" style="position: relative;">
                <input type="password" id="password" placeholder="Password" name="password" minlength="8" required>
                <img src="{{ asset('images/passeyeicon.png') }}" alt="Show/Hide Password" 
                     id="togglePassword" 
                     style="width: 20px; height: 20px; position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
            </div>
            
            <!-- Confirm Password with Toggle Eye -->
            <div class="password-row" style="position: relative;">
                <input type="password" id="confirmPassword" placeholder="Confirm Password" name="password_confirmation" minlength="8" required>
                <img src="{{ asset('images/passeyeicon.png') }}" alt="Show/Hide Password" 
                     id="toggleConfirmPassword" 
                     style="width: 20px; height: 20px; position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
            </div>
            
            <button type="submit" class="signup-btn">Sign Up</button>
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
  const regionSelect = document.getElementById('regionSelect');
  const citySelect = document.getElementById('citySelect');
  const barangaySelect = document.getElementById('barangaySelect');
  const signupForm = document.getElementById("signupForm");
  const successModal = document.getElementById("successModal");
  const closeModal = document.getElementById("closeModal");

  @if(old('region'))
    window.oldRegion = "{{ old('region') }}";
    window.oldCity = "{{ old('city') }}";
    window.oldBarangay = "{{ old('barangay') }}";
  @endif

  async function loadRegions() {
    const res = await fetch("https://psgc.gitlab.io/api/regions/");
    const regions = await res.json();

    regions.forEach(region => {
      const option = document.createElement("option");
      option.value = region.code;
      option.textContent = region.name;
      if (typeof window.oldRegion !== 'undefined' && region.code === window.oldRegion) {
        option.selected = true;
      }
      regionSelect.appendChild(option);
    });

    if (typeof window.oldRegion !== 'undefined') {
      regionSelect.dispatchEvent(new Event('change'));
    }
  }

  regionSelect.addEventListener("change", async () => {
    citySelect.innerHTML = '<option value="" disabled selected>Select City</option>';
    barangaySelect.innerHTML = '<option value="" disabled selected>Select Barangay</option>';
    citySelect.disabled = true;
    barangaySelect.disabled = true;

    const regionCode = regionSelect.value;

    if (regionCode) {
      if (regionCode === "130000000") {
        const ncrCitiesRes = await fetch(`https://psgc.gitlab.io/api/regions/${regionCode}/cities-municipalities/`);
        const ncrCities = await ncrCitiesRes.json();

        ncrCities.forEach(city => {
          const option = document.createElement("option");
          option.value = city.code;
          option.textContent = city.name;
          if (typeof window.oldCity !== 'undefined' && city.code === window.oldCity) {
            option.selected = true;
          }
          citySelect.appendChild(option);
        });

        citySelect.disabled = false;
        if (typeof window.oldCity !== 'undefined') {
          setTimeout(() => {
            citySelect.dispatchEvent(new Event('change'));
          }, 100);
        }
        return;
      }

      const res = await fetch(`https://psgc.gitlab.io/api/regions/${regionCode}/provinces/`);
      const provinces = await res.json();

      for (const prov of provinces) {
        const cityRes = await fetch(`https://psgc.gitlab.io/api/provinces/${prov.code}/cities-municipalities/`);
        const cities = await cityRes.json();

        cities.forEach(city => {
          const option = document.createElement("option");
          option.value = city.code;
          option.textContent = city.name;
          if (typeof window.oldCity !== 'undefined' && city.code === window.oldCity) {
            option.selected = true;
          }
          citySelect.appendChild(option);
        });
      }

      citySelect.disabled = false;
      if (typeof window.oldCity !== 'undefined') {
        setTimeout(() => {
          citySelect.dispatchEvent(new Event('change'));
        }, 100);
      }
    }
  });

  citySelect.addEventListener("change", async () => {
    barangaySelect.innerHTML = '<option value="" disabled selected>Select Barangay</option>';
    barangaySelect.disabled = true;

    const cityCode = citySelect.value;

    if (cityCode) {
      const res = await fetch(`https://psgc.gitlab.io/api/cities-municipalities/${cityCode}/barangays/`);
      const barangays = await res.json();

      barangays.forEach(brgy => {
        const option = document.createElement("option");
        option.value = brgy.code;
        option.textContent = brgy.name;
        if (typeof window.oldBarangay !== 'undefined' && brgy.code === window.oldBarangay) {
          option.selected = true;
        }
        barangaySelect.appendChild(option);
      });

      barangaySelect.disabled = false;
    }
  });

  loadRegions();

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
  const phoneInput = document.querySelector('input[name="phone"]');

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

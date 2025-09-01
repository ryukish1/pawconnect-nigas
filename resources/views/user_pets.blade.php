{{-- resources/views/user-pets.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PawConnect</title>
  <link rel="stylesheet" href="{{ asset('css/User-pets.css') }}">
</head>
<body>
  <!-- Navigation Bar -->
  <header class="navbar">
    <div class="logo">
      <a href="{{ url('/') }}">
        <img src="{{ asset('images/PET_logo.png') }}" alt="PawConnect Logo" class="logo-img">
      </a>
      PawConnect
    </div>
    <nav class="nav-links">
      <a href="{{ url('home') }}">Home</a>
      <a href="{{ url('user-pets') }}">Pets</a>
      <a href="{{ url('about') }}">About</a>
      <a href="{{ url('login') }}">Login</a>
    </nav>
    <div class="menu-icon" id="menu-icon">&#9776;</div>
  </header>

  <!-- Search + Filter -->
  <div class="search-filter">
    <input type="text" id="searchInput" placeholder="Search pets...">

    <!-- Type Dropdown -->
    <select id="typeSelect">
      <option value="" disabled selected hidden>Type</option>
      <option value="dog">Dog</option>
      <option value="cat">Cat</option>
    </select>

    <!-- Breed Dropdown -->
    <select id="breedSelect">
      <option value="" disabled selected hidden>Breed</option>
    </select>

    <!-- Sex Dropdown -->
    <select id="sexSelect"> 
      <option value="" disabled selected hidden>Sex</option>
      <option value="m">Male</option>
      <option value="f">Female</option>
    </select>

    <!-- Search Button -->
    <button id="searchBtn">Search</button>
  </div>

  <!-- Pets Container -->
  <div class="pets-container" id="petsContainer">
    <!-- Sample pets (dogs + cats) -->
    <div class="pet-card" data-type="dog" data-breed="Aspin" data-sex="m">
      <div class="pet-image">
        <img src="{{ asset('images/dog1.jfif') }}" alt="">
      </div>
      <div class="pet-details">
        <p>Name: Chuchu</p>
        <p>Breed: Aspin</p>
        <p>Sex: Male</p>
        <p>Status: Available</p>
      </div>
      <button class="adopt-btn">Adopt Me</button>
    </div>

    <div class="pet-card" data-type="dog" data-breed="Aspin" data-sex="f">
      <div class="pet-image">
        <img src="{{ asset('images/dog3.jfif') }}" alt="">
      </div>
      <div class="pet-details">
        <p>Name: Bella</p>
        <p>Breed: Aspin</p>
        <p>Sex: Female</p>
        <p>Status: Available</p>
      </div>
      <button class="adopt-btn">Adopt Me</button>
    </div>

    <div class="pet-card" data-type="cat" data-breed="Puspin" data-sex="f">
      <div class="pet-image">
        <img src="{{ asset('images/cat1.jfif') }}" alt="">
      </div>
      <div class="pet-details">
        <p>Name: Mimi</p>
        <p>Breed: Puspin</p>
        <p>Sex: Female</p>
        <p>Status: Available</p>
      </div>
      <button class="adopt-btn">Adopt Me</button>
    </div>

    <div class="pet-card" data-type="cat" data-breed="Puspin" data-sex="m">
      <div class="pet-image">
        <img src="{{ asset('images/cat2.jfif') }}" alt="">
      </div>
      <div class="pet-details">
        <p>Name: Leo</p>
        <p>Breed: Puspin</p>
        <p>Sex: Male</p>
        <p>Status: Available</p>
      </div>
      <button class="adopt-btn">Adopt Me</button>
    </div>
  </div>

  <!-- Modal -->
  <div id="adoptModal" class="modal">
    <div class="modal-content">
      <span class="close-btn" id="closeModal">&times;</span>
      <h2>Adoption Form</h2>

      <!-- Intro text block -->
      <div class="intro-text">
        <h3>Give a Rescue Fur Baby Their Forever Home</h3>
        <p>
          Welcoming a rescued pet into your life is more than just an act of kindness—it's a gift of love, 
          care, and a brand-new beginning. Each fur baby at Biyaya Animal Sanctuary is waiting for a family 
          to call their own.
        </p>
        <p>
          Complete this short form to start your adoption journey today and help us create a future where 
          every rescued pet finds a loving home. 
        </p>
      </div>

      <form>
        <label for="name">Full Name:</label>
        <input type="text" id="name" required placeholder="e.g. Juan Dela Cruz">

        <label for="address">Address:</label>
        <input type="text" id="address" required placeholder="e.g. 123 Sampaguita St., Quezon City">

        <label for="email">Email:</label>
        <input type="email" id="email" required placeholder="e.g. juan@example.com">

        <label for="phone">Contact Number:</label>
        <input 
          type="tel" 
          id="phone" 
          name="phone" 
          pattern="[0-9]{11}" 
          maxlength="11" 
          required
          placeholder="e.g. 09123456789"
        >

        <button type="submit">Submit Form</button>
      </form>
    </div>
  </div>

  <!-- Inline JS -->
<script>
    // Modal logic
    const modal = document.getElementById('adoptModal');
    const closeBtn = document.getElementById('closeModal');

    // Target everything except modal for blur
    function addBlur() {
      document.querySelectorAll("body > *:not(#adoptModal)").forEach(el => {
        el.classList.add("blurred");
      });
    }
    function removeBlur() {
      document.querySelectorAll("body > *:not(#adoptModal)").forEach(el => {
        el.classList.remove("blurred");
      });
    }

    document.querySelectorAll('.adopt-btn').forEach(button => {
      button.addEventListener('click', () => {
        modal.style.display = 'flex';
        addBlur();
      });
    });

    closeBtn.onclick = () => {
      modal.style.display = 'none';
      removeBlur();
    };

    window.onclick = (e) => { 
      if (e.target === modal) {
        modal.style.display = 'none'; 
        removeBlur();
      }
    };

    // Breed select (LOCAL ONLY)
    const typeSelect = document.getElementById("typeSelect");
    const breedSelect = document.getElementById("breedSelect");

    function loadBreeds(type) {
      breedSelect.innerHTML = '<option value="" disabled selected hidden>Breed</option>';

      if (type === "dog") {
        ["Aspin"].forEach(local => {
          const option = document.createElement("option");
          option.value = local;
          option.textContent = local;
          breedSelect.appendChild(option);
        });
      }
      if (type === "cat") {
        ["Puspin"].forEach(local => {
          const option = document.createElement("option");
          option.value = local;
          option.textContent = local;
          breedSelect.appendChild(option);
        });
      }
    }

    typeSelect.addEventListener("change", (e) => {
      loadBreeds(e.target.value);
    });

    // Filtering
    document.getElementById("searchBtn").addEventListener("click", () => {
      const type = typeSelect.value;
      const breed = breedSelect.value;
      const sex = document.getElementById("sexSelect").value;
      const searchText = document.querySelector("input").value.toLowerCase();

      document.querySelectorAll(".pet-card").forEach(card => {
        const cardType = card.dataset.type;
        const cardBreed = card.dataset.breed;
        const cardSex = card.dataset.sex;
        const cardText = card.innerText.toLowerCase();

        let show = true;
        if (type && type !== cardType) show = false;
        if (breed && breed !== cardBreed) show = false;
        if (sex && sex !== cardSex) show = false;
        if (searchText && !cardText.includes(searchText)) show = false;

        card.style.display = show ? "block" : "none";
      });
    });
</script>



</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>PawConnect</title>
  <link rel="stylesheet" href="{{ asset('css/home.css') }}">
  <link rel="preload" as="image" href="{{ asset('images/car_1.jpg') }}">
  <link rel="preload" as="image" href="{{ asset('images/car_2.jpg') }}">
  <link rel="preload" as="image" href="{{ asset('images/car_3.jpg') }}">
</head>
<body>

  <!-- ===== NAVBAR ===== -->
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


  <!-- ===== HERO / FADE CAROUSEL ===== -->
  <section class="hero" aria-label="Featured pets">
    <div class="hero-carousel" id="heroCarousel">
      <div class="hero-slide is-active" style="--bg:url('{{ asset('images/car_1.jpg') }}')">
        <div class="hero-overlay"></div>
        <div class="hero-content">
          <h1>Find Your Forever Friend 🐾</h1>
          <p>Connecting pets to loving homes—one adoption at a time.</p>
          <a href="{{ url('/pets') }}" class="btn btn--primary">Browse Pets</a>
        </div>
      </div>

      <div class="hero-slide" style="--bg:url('{{ asset('images/car_2.jpg') }}')">
        <div class="hero-overlay"></div>
        <div class="hero-content">
          <h1>Dogs, Cats & More</h1>
          <p>From wagging tails to cozy purrs—your match is here.</p>
          <a href="{{ url('/pets') }}#dogs" class="btn btn--primary">See Dogs</a>
        </div>
      </div>

      <div class="hero-slide" style="--bg:url('{{ asset('images/car_3.jpg') }}')">
        <div class="hero-overlay"></div>
        <div class="hero-content">
          <h1>Join Our Events</h1>
          <p>Meet adoptable pets and our partner shelters near you.</p>
          <a href="{{ url('/about') }}#events" class="btn btn--primary">Upcoming Events</a>
        </div>
      </div>

      <!-- Controls -->
      <button class="hero-control prev" aria-label="Previous slide" id="prevSlide">❮</button>
      <button class="hero-control next" aria-label="Next slide" id="nextSlide">❯</button>

      <!-- Dots -->
      <div class="hero-dots" id="heroDots" aria-label="Slide Indicators"></div>
    </div>
  </section>

  <!-- ===== QUICK ACTIONS ===== -->
  <section class="quick-actions" aria-label="Quick actions">
    <a href="{{ url('/pets') }}" class="qcard">
      <div class="qemoji" aria-hidden="true">🐶</div>
      <h3>Adopt a Pet</h3>
      <p>See available pets and find your match.</p>
      <span class="link">Browse now →</span>
    </a>
    <a href="#" class="qcard" onclick="event.preventDefault(); openRehomeModal(); return false;">
      <div class="qemoji" aria-hidden="true">🏠</div>
      <h3>Rehome Your Pet</h3>
      <p>Partner with us to help more pets.</p>
      <span class="link">Become a partner →</span>
    </a>
    <a href="#" class="qcard" onclick="event.preventDefault(); openCareTipsModal(); return false;">
      <div class="qemoji" aria-hidden="true">📚</div>
      <h3>Pet Care Tips</h3>
      <p>Expert advice for new pet parents.</p>
      <span class="link">Learn more →</span>
    </a>
  </section>

  <!-- ===== WELCOME ===== -->
  <section class="welcome-section">
    <h2>Connecting People & Pets, One Adoption at a Time</h2>
    <p>Your trusted platform to connect with lovable pets in need of forever homes. We collaborate with verified shelters to make adoption simple, safe, and heartwarming.</p>
  </section>


  <!-- ===== HAPPY STORIES (Optional Showcase) ===== -->
  <section class="stories" aria-label="Happy adoption stories">
    <div class="stories-inner">
      <div class="story-card">
        <div class="story-photo" style="--ph:url('{{ asset('images/car_2.jpg') }}')"></div>
        <div class="story-copy">
          <h4>Luna</h4>
          <p>“From shelter shy to sofa queen—thank you, PawConnect!”</p>
        </div>
      </div>
      <div class="story-card">
        <div class="story-photo" style="--ph:url('{{ asset('images/car_1.jpg') }}')"></div>
        <div class="story-copy">
          <h4>Milo</h4>
          <p>“Best friend found. Our home feels complete.”</p>
        </div>
      </div>
      <div class="story-card">
        <div class="story-photo" style="--ph:url('{{ asset('images/car_3.jpg') }}')"></div>
        <div class="story-copy">
          <h4>Cleo</h4>
          <p>“We met at an adoption event—and never looked back.”</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== REHOME PET MODAL ===== -->
  <div id="rehomeModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Rehome Your Pet</h2>
        <span class="close" onclick="closeRehomeModal()">&times;</span>
      </div>
      <div class="modal-body">
        <form id="rehomeForm">
          <div class="form-group">
            <label for="petName">Pet's Name *</label>
            <input type="text" id="petName" name="petName" required>
          </div>
          
          <div class="form-group">
            <label for="petSpecies">Species *</label>
            <select id="petSpecies" name="petSpecies" required>
              <option value="">Select species</option>
              <option value="dog">Dog</option>
              <option value="cat">Cat</option>
              <option value="bird">Bird</option>
              <option value="rabbit">Rabbit</option>
              <option value="other">Other</option>
            </select>
          </div>
          
          <div class="form-group">
            <label for="petBreed">Breed</label>
            <input type="text" id="petBreed" name="petBreed" placeholder="e.g., Golden Retriever, Persian">
          </div>
          
          <div class="form-group">
            <label for="petAge">Age</label>
            <input type="text" id="petAge" name="petAge" placeholder="e.g., 2 years old">
          </div>
          
          <div class="form-group">
            <label for="petGender">Gender</label>
            <select id="petGender" name="petGender">
              <option value="">Select gender</option>
              <option value="male">Male</option>
              <option value="female">Female</option>
            </select>
          </div>
          
          <div class="form-group">
            <label for="petDescription">Pet Description *</label>
            <textarea id="petDescription" name="petDescription" rows="4" required placeholder="Tell us about your pet's personality, health, and why you need to rehome them..."></textarea>
          </div>
          
          <div class="form-group">
            <label for="ownerName">Your Name *</label>
            <input type="text" id="ownerName" name="ownerName" required>
          </div>
          
          <div class="form-group">
            <label for="ownerEmail">Your Email *</label>
            <input type="email" id="ownerEmail" name="ownerEmail" required>
          </div>
          
          <div class="form-group">
            <label for="ownerPhone">Your Phone</label>
            <input type="tel" id="ownerPhone" name="ownerPhone">
          </div>
          
          <div class="form-group">
            <label for="ownerLocation">Your Location *</label>
            <input type="text" id="ownerLocation" name="ownerLocation" required placeholder="City, State">
          </div>
          
          <div class="form-actions">
            <button type="button" onclick="closeRehomeModal()" class="btn btn--secondary">Cancel</button>
            <button type="submit" class="btn btn--primary">Submit Rehoming Request</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ===== PET CARE TIPS MODAL ===== -->
  <div id="careTipsModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Pet Care Tips</h2>
        <span class="close" onclick="closeCareTipsModal()">&times;</span>
      </div>
      <div class="modal-body">
        <div class="care-tips-content">
          <div class="tip-section">
            <h3>🐕 Dog Care Basics</h3>
            <ul>
              <li><strong>Feeding:</strong> Feed high-quality dog food twice daily. Avoid human foods like chocolate, grapes, and onions.</li>
              <li><strong>Exercise:</strong> Daily walks and playtime are essential for physical and mental health.</li>
              <li><strong>Grooming:</strong> Regular brushing, nail trimming, and dental care prevent health issues.</li>
              <li><strong>Training:</strong> Positive reinforcement training builds trust and good behavior.</li>
              <li><strong>Veterinary Care:</strong> Annual checkups and vaccinations keep your dog healthy.</li>
            </ul>
          </div>

          <div class="tip-section">
            <h3>🐱 Cat Care Essentials</h3>
            <ul>
              <li><strong>Litter Box:</strong> Keep clean and accessible. One box per cat plus one extra.</li>
              <li><strong>Feeding:</strong> Provide fresh water daily and high-quality cat food.</li>
              <li><strong>Scratching Posts:</strong> Essential for nail health and stress relief.</li>
              <li><strong>Playtime:</strong> Interactive toys and play sessions prevent boredom.</li>
              <li><strong>Indoor Safety:</strong> Remove toxic plants and secure windows and balconies.</li>
            </ul>
          </div>

          <div class="tip-section">
            <h3>🏠 General Pet Care</h3>
            <ul>
              <li><strong>Safe Environment:</strong> Pet-proof your home by removing hazards and toxic substances.</li>
              <li><strong>Identification:</strong> Microchip and ID tags help reunite lost pets with families.</li>
              <li><strong>Emergency Preparedness:</strong> Have a pet first-aid kit and know your vet's emergency number.</li>
              <li><strong>Socialization:</strong> Expose pets to new experiences gradually and positively.</li>
              <li><strong>Mental Stimulation:</strong> Puzzle toys and training exercises keep pets engaged.</li>
            </ul>
          </div>

          <div class="tip-section">
            <h3>⚠️ Warning Signs</h3>
            <p>Contact your veterinarian immediately if you notice:</p>
            <ul>
              <li>Loss of appetite or excessive thirst</li>
              <li>Lethargy or unusual behavior changes</li>
              <li>Difficulty breathing or persistent coughing</li>
              <li>Vomiting, diarrhea, or constipation</li>
              <li>Limping or difficulty moving</li>
            </ul>
          </div>

          <div class="tip-section">
            <h3>📞 Emergency Contacts</h3>
            <p>Keep these numbers handy:</p>
            <ul>
              <li><strong>Your Veterinarian:</strong> [Your vet's phone number]</li>
              <li><strong>Emergency Vet:</strong> [24/7 emergency clinic]</li>
              <li><strong>Pet Poison Hotline:</strong> (855) 764-7661</li>
              <li><strong>Animal Control:</strong> [Local animal control number]</li>
            </ul>
          </div>
        </div>
        
        <div class="form-actions">
          <button type="button" onclick="closeCareTipsModal()" class="btn btn--primary">Got It!</button>
        </div>
      </div>
    </div>
  </div>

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

  <!-- ===== SCRIPTS ===== -->
  <script>
    // Ensure DOM is loaded before running modal functions
    document.addEventListener('DOMContentLoaded', function() {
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

    // Fade Carousel
    const slides = Array.from(document.querySelectorAll('.hero-slide'));
    const dotsWrap = document.getElementById('heroDots');
    const prevBtn = document.getElementById('prevSlide');
    const nextBtn = document.getElementById('nextSlide');
    
    if (slides.length > 0 && dotsWrap && prevBtn && nextBtn) {
      let current = 0;
      let autoTimer;

      function makeDots() {
        slides.forEach((_, i) => {
          const b = document.createElement('button');
          b.className = 'dot' + (i === 0 ? ' active' : '');
          b.setAttribute('aria-label', 'Go to slide ' + (i + 1));
          b.addEventListener('click', () => goTo(i));
          dotsWrap.appendChild(b);
        });
      }

      function setActive(i) {
        slides.forEach((s, idx) => s.classList.toggle('is-active', idx === i));
        if (dotsWrap.children.length > 0) {
          [...dotsWrap.children].forEach((d, idx) => d.classList.toggle('active', idx === i));
        }
      }

      function goTo(i) {
        current = (i + slides.length) % slides.length;
        setActive(current);
        restartAuto();
      }

      function next() { goTo(current + 1); }
      function prev() { goTo(current - 1); }

      function startAuto() {
        autoTimer = setInterval(next, 6000);
      }
      function restartAuto() {
        clearInterval(autoTimer);
        startAuto();
      }

      makeDots();
      startAuto();
      nextBtn.addEventListener('click', next);
      prevBtn.addEventListener('click', prev);

      // Reduce motion respect
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        clearInterval(autoTimer);
      }
    }

    // Rehome Modal Functions
    window.openRehomeModal = function() {
      console.log('Opening rehome modal...');
      const modal = document.getElementById('rehomeModal');
      if (modal) {
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden'; // Prevent background scrolling
      } else {
        console.error('Modal element not found!');
      }
    }

    window.closeRehomeModal = function() {
      console.log('Closing rehome modal...');
      const modal = document.getElementById('rehomeModal');
      if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto'; // Restore scrolling
        const form = document.getElementById('rehomeForm');
        if (form) form.reset(); // Clear form
      }
    }

    // Pet Care Tips Modal Functions
    window.openCareTipsModal = function() {
      console.log('Opening care tips modal...');
      const modal = document.getElementById('careTipsModal');
      if (modal) {
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden'; // Prevent background scrolling
      } else {
        console.error('Care tips modal element not found!');
      }
    }

    window.closeCareTipsModal = function() {
      console.log('Closing care tips modal...');
      const modal = document.getElementById('careTipsModal');
      if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto'; // Restore scrolling
      }
    }

    // Close modal when clicking outside of it
    window.onclick = function(event) {
      const rehomeModal = document.getElementById('rehomeModal');
      const careTipsModal = document.getElementById('careTipsModal');
      
      if (event.target === rehomeModal) {
        closeRehomeModal();
      }
      if (event.target === careTipsModal) {
        closeCareTipsModal();
      }
    }

    // Handle form submission
    document.getElementById('rehomeForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      // Get form data
      const formData = new FormData(this);
      const data = Object.fromEntries(formData);
      
      // Simple validation
      if (!data.petName || !data.petSpecies || !data.petDescription || !data.ownerName || !data.ownerEmail || !data.ownerLocation) {
        alert('Please fill in all required fields.');
        return;
      }
      
      // Here you would typically send the data to your server
      // For now, we'll just show a success message
      alert('Thank you! Your rehoming request has been submitted. We will contact you soon.');
      closeRehomeModal();
    });
    }); // End DOMContentLoaded
  </script>
</body>
</html>
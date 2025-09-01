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
    <a href="{{ url('/about') }}#partners" class="qcard">
      <div class="qemoji" aria-hidden="true">🏠</div>
      <h3>Join Our Shelter Network</h3>
      <p>Partner with us to help more pets.</p>
      <span class="link">Become a partner →</span>
    </a>
    <a href="{{ url('/about') }}#care" class="qcard">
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

  <!-- ===== FEATURES ===== -->
  <section class="features-section" aria-label="Why PawConnect">
    <article class="feature">
      <img src="{{ asset('images/adopt_icon.jpg') }}" alt="Adoption icon">
      <h3>Easy Adoption</h3>
      <p>Seamless applications and clear guidance—adopt with confidence.</p>
    </article>

    <article class="feature">
      <img src="{{ asset('images/shelter_icon.jpg') }}" alt="Shelter icon">
      <h3>Partnered Shelters</h3>
      <p>We work with trusted organizations to ensure pet safety and care.</p>
    </article>

    <article class="feature">
      <img src="{{ asset('images/care_icon.jpg') }}" alt="Care icon">
      <h3>Care Tips</h3>
      <p>Get practical advice and checklists for a great start together.</p>
    </article>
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
  </script>
</body>
</html>
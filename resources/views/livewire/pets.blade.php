@push('styles')
<link rel="stylesheet" href="{{ asset('css/pets-responsive.css') }}">
@endpush

<div class="pets-page-container">
  <!-- Filter Toolbar -->
  <div class="filter-toolbar">
    <div class="filter-container">
      <input type="text" wire:model.live="search" wire:keyup="searchPets" placeholder="Search pets..." class="search-input">

      <!-- Type Dropdown -->
      <select wire:model.live="type" wire:change="searchPets" class="filter-select">
        <option value="" disabled selected hidden>Type</option>
        <option value="dog">Dog</option>
        <option value="cat">Cat</option>
      </select>

      <!-- Breed Dropdown -->
      <select wire:model.live="breed" wire:change="searchPets" class="filter-select">
        <option value="" disabled selected hidden>Breed</option>
        @if($type === 'dog')
          <option value="Aspin">Aspin</option>
        @elseif($type === 'cat')
          <option value="Puspin">Puspin</option>
        @endif
      </select>

      <!-- Sex Dropdown -->
      <select wire:model.live="sex" wire:change="searchPets" class="filter-select"> 
        <option value="" disabled selected hidden>Sex</option>
        <option value="m">Male</option>
        <option value="f">Female</option>
      </select>

      <!-- Search Button -->
      <button wire:click="searchPets" class="search-btn">Search</button>
    </div>
  </div>

  <!-- Pets Grid Container -->
  <div class="pets-grid-container">
    @forelse ($pets as $pet)
      <div class="pet-card" 
           data-type="{{ $pet->type }}" 
           data-breed="{{ $pet->breed }}" 
           data-sex="{{ $pet->gender }}">
        {{-- Pet Image --}}
        <div class="pet-image-container">
          <img src="{{ asset('images/pets/' . $pet->pet_image) }}" 
               alt="{{ $pet->pet_name }}" 
               class="pet-image"
               onerror="this.src='{{ asset('images/PET_logo.png') }}'"
               loading="lazy">
        </div>

        {{-- Pet Info --}}
        <div class="pet-info">
          <h3 class="pet-name">{{ $pet->pet_name }}</h3>
          <div class="pet-details">
            <span class="pet-type">{{ ucfirst($pet->type) }}</span>
            <span class="pet-age">{{ $pet->age }} yrs</span>
            <span class="pet-gender">{{ ucfirst($pet->gender) }}</span>
          </div>
          <p class="pet-breed">{{ $pet->breed }} - {{ $pet->color }}</p>
          <p class="pet-description">{{ $pet->description }}</p>

          {{-- Status Badge --}}
          <div class="pet-status">
            <span class="status-badge {{ strtolower($pet->status) === 'available' ? 'status-available' : 'status-reserved' }}">
              {{ ucfirst($pet->status) }}
            </span>
          </div>

          {{-- Action Button --}}
          <div class="pet-action">
            @if($pet->status === 'available')
              <x-button variant="primary" size="medium" wire:click="adoptPet({{ $pet->id }})" class="w-full">
                Adopt Me
              </x-button>
            @elseif($pet->status === 'on_hold')
              <div class="status-badge status-on-hold">
                <span class="status-icon">⏳</span>
                <span class="status-text">On Hold</span>
              </div>
            @elseif($pet->status === 'adopted')
              <div class="status-badge status-adopted">
                <span class="status-icon">✅</span>
                <span class="status-text">Adopted</span>
              </div>
            @endif
          </div>
        </div>
      </div>
    @empty
      <div class="no-pets-message">
        <p>No pets available.</p>
      </div>
    @endforelse
  </div>

  <!-- Modal -->
  <div id="adoptModal" class="modal">
    <!-- Backdrop with blur effect -->
    <div class="modal-backdrop">
      <!-- Modal Container -->
      <div class="modal-container">
        <!-- Modal Header -->
        <div class="modal-header">
          <div class="modal-header-content">
            <div class="modal-icon">
              <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
              </svg>
            </div>
            <div class="modal-title-section">
              <h3 class="modal-title">Adoption Form</h3>
              <p class="modal-subtitle">Give a rescue fur baby their forever home</p>
            </div>
          </div>
          <!-- Close Button -->
          <button type="button" id="closeModal" class="modal-close-btn">
            &times;
          </button>
        </div>

        <!-- Modal Body -->
        <div class="modal-body">
          <!-- Intro text block -->
          <div class="intro-text">
            <h4 class="intro-title">Give a Rescue Fur Baby Their Forever Home</h4>
            <p class="intro-description">
              Welcoming a rescued pet into your life is more than just an act of kindness—it's a gift of love, 
              care, and a brand-new beginning. Each fur baby at Biyaya Animal Sanctuary is waiting for a family 
              to call their own.
            </p>
            <p class="intro-description">
              Complete this short form to start your adoption journey today and help us create a future where 
              every rescued pet finds a loving home. 
            </p>
          </div>

          <form class="adoption-form">
            <div class="form-group">
              <label for="name" class="form-label">Full Name:</label>
              <input type="text" id="name" class="form-input" required placeholder="e.g. Juan Dela Cruz">
            </div>

            <div class="form-group">
              <label for="address" class="form-label">Address:</label>
              <input type="text" id="address" class="form-input" required placeholder="e.g. 123 Sampaguita St., Quezon City">
            </div>

            <div class="form-group">
              <label for="email" class="form-label">Email:</label>
              <input type="email" id="email" class="form-input" required placeholder="e.g. juan@example.com">
            </div>

            <div class="form-group">
              <label for="phone" class="form-label">Contact Number:</label>
              <input 
                type="tel" 
                id="phone" 
                name="phone" 
                class="form-input"
                pattern="[0-9]{11}" 
                maxlength="11" 
                required
                placeholder="e.g. 09123456789"
              >
            </div>

            <div class="form-actions">
              <button type="button" id="cancelBtn" class="btn-cancel">Cancel</button>
              <button type="submit" class="btn-submit">Submit Form</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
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
</script>

<style>
.status-badge {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  padding: 0.75rem 1rem;
  border-radius: 8px;
  font-weight: 600;
  font-size: 0.875rem;
  width: 100%;
}

.status-on-hold {
  background-color: #fef3c7;
  color: #92400e;
  border: 2px solid #f59e0b;
}

.status-adopted {
  background-color: #d1fae5;
  color: #065f46;
  border: 2px solid #10b981;
}

.status-icon {
  font-size: 1rem;
}

.status-text {
  font-weight: 600;
}
</style>
@endpush

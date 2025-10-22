@extends('layouts.app')

@section('title', 'Adoption Form - PawConnect')

@section('content')
<div class="adoption-container">
    <div class="adoption-header">
        <h1>Adoption Application</h1>
        <p class="adoption-subtitle">Give {{ $pet->pet_name }} a loving home</p>
    </div>
    
    <div class="pet-info-card">
        <div class="pet-image">
            <img src="{{ asset('images/pets/' . $pet->pet_image) }}" alt="{{ $pet->pet_name }}" onerror="this.src='{{ asset('images/PET_logo.png') }}'">
        </div>
        <div class="pet-details">
            <h3>{{ $pet->pet_name }}</h3>
            <p><strong>Type:</strong> {{ ucfirst($pet->type) }}</p>
            <p><strong>Breed:</strong> {{ $pet->breed }}</p>
            <p><strong>Age:</strong> {{ $pet->age }} years old</p>
            <p><strong>Gender:</strong> {{ ucfirst($pet->gender) }}</p>
            <p><strong>Description:</strong> {{ $pet->description }}</p>
        </div>
    </div>
    
    <div class="adoption-form-container">
        <h2>Adoption Application Form</h2>
        
        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif
        
        <form method="POST" action="{{ route('adoption.store', $pet->id) }}" class="adoption-form">
            @csrf
            
            <div class="form-group">
                <label for="full_name">Full Name *</label>
                <input type="text" id="full_name" name="full_name" value="{{ old('full_name', auth()->user()->first_name . ' ' . auth()->user()->last_name) }}" required>
                @error('full_name')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                @error('email')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number *</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required>
                @error('phone')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="address">Address *</label>
                <textarea id="address" name="address" rows="3" required>{{ old('address') }}</textarea>
                @error('address')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="reason">Why do you want to adopt {{ $pet->pet_name }}? *</label>
                <textarea id="reason" name="reason" rows="4" required placeholder="Please tell us about your experience with pets, your living situation, and why you think you'd be a good fit for this pet.">{{ old('reason') }}</textarea>
                @error('reason')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="message">Additional Message (Optional)</label>
                <textarea id="message" name="message" rows="3" placeholder="Any additional information you'd like to share...">{{ old('message') }}</textarea>
                @error('message')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group checkbox-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="terms" required>
                    <span class="checkmark"></span>
                    I agree to the <a href="#" class="link">Terms and Conditions</a> and <a href="#" class="link">Privacy Policy</a>
                </label>
                @error('terms')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group checkbox-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="newsletter">
                    <span class="checkmark"></span>
                    I would like to receive updates about PawConnect and pet care tips
                </label>
            </div>
            
            <div class="form-actions">
                <x-button variant="secondary" size="medium" href="{{ route('pets.index') }}">Cancel</x-button>
                <x-button variant="primary" size="medium" type="submit">Submit Adoption Request</x-button>
            </div>
        </form>
    </div>
</div>

<style>
.adoption-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 2rem;
}

.adoption-header {
    text-align: center;
    margin-bottom: 2rem;
}

.adoption-header h1 {
    font-size: 2.5rem;
    color: var(--brown-900);
    margin-bottom: 0.5rem;
}

.adoption-subtitle {
    font-size: 1.2rem;
    color: var(--brown-500);
}

.pet-info-card {
    display: flex;
    gap: 2rem;
    background: var(--beige-50);
    padding: 2rem;
    border-radius: 12px;
    margin-bottom: 2rem;
    border-left: 4px solid var(--gold-400);
}

.pet-image img {
    width: 200px;
    height: 200px;
    object-fit: cover;
    border-radius: 10px;
}

.pet-details h3 {
    color: var(--brown-900);
    font-size: 1.5rem;
    margin-bottom: 1rem;
}

.pet-details p {
    margin-bottom: 0.5rem;
    color: var(--text);
}

.adoption-form-container {
    background: white;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.adoption-form-container h2 {
    color: var(--brown-900);
    margin-bottom: 1.5rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: var(--brown-900);
    margin-bottom: 0.5rem;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 0.75rem;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--gold-400);
    box-shadow: 0 0 0 3px rgba(214, 173, 66, 0.1);
}

.error {
    color: #dc2626;
    font-size: 0.875rem;
    margin-top: 0.25rem;
    display: block;
}

.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    margin-top: 2rem;
    padding-top: 1rem;
    border-top: 1px solid #e5e7eb;
}

.btn-cancel,
.btn-submit {
    padding: 0.8rem 1.5rem;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.btn-cancel {
    background: #e5e7eb;
    color: #374151;
}

.btn-cancel:hover {
    background: #d1d5db;
}

.btn-submit {
    background: var(--gold-500);
    color: white;
}

.btn-submit:hover {
    background: #c19a3a;
    transform: translateY(-1px);
}

.alert {
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1.5rem;
}

.alert-error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}

@media (max-width: 768px) {
    .pet-info-card {
        flex-direction: column;
        text-align: center;
    }
    
    .pet-image img {
        width: 150px;
        height: 150px;
    }
    
    .form-actions {
        flex-direction: column;
    }
}
</style>
@endsection

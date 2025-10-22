@extends('layouts.app')

@section('title', 'My Adoptions - PawConnect')

@section('content')
<div class="adoption-history-container">
    <div class="adoption-header">
        <h1>My Adoption Applications</h1>
        <p class="adoption-subtitle">Track your adoption applications and their status</p>
    </div>
    
    <div class="adoption-history-content">
        @if($requests->count() > 0)
            <div class="requests-list">
                @foreach($requests as $request)
                    <div class="request-card">
                        <div class="request-pet-info">
                            <div class="pet-image">
                                <img src="{{ asset('images/pets/' . $request->pet->pet_image) }}" 
                                     alt="{{ $request->pet->pet_name }}"
                                     onerror="this.src='{{ asset('images/PET_logo.png') }}'">
                            </div>
                            <div class="pet-details">
                                <h3>{{ $request->pet->pet_name }}</h3>
                                <p><strong>Breed:</strong> {{ $request->pet->breed }}</p>
                                <p><strong>Age:</strong> {{ $request->pet->age }} years old</p>
                                <p><strong>Gender:</strong> {{ ucfirst($request->pet->gender) }}</p>
                                @if($request->message)
                                    <p><strong>Your Message:</strong> {{ $request->message }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="request-status">
                            <div class="status-badge status-{{ $request->status }}">
                                @if($request->status === 'pending')
                                    <span class="status-icon">⏳</span>
                                    <span class="status-text">Pending Review</span>
                                @elseif($request->status === 'approved')
                                    <span class="status-icon">✅</span>
                                    <span class="status-text">Approved</span>
                                @elseif($request->status === 'declined')
                                    <span class="status-icon">❌</span>
                                    <span class="status-text">Declined</span>
                                @endif
                            </div>
                            <div class="request-date">
                                Submitted: {{ $request->created_at->format('M d, Y g:i A') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="no-applications">
                <div class="no-applications-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h3>No Applications Yet</h3>
                <p>You haven't submitted any adoption applications yet.</p>
                <x-button variant="primary" size="medium" href="{{ route('pets.index') }}">Browse Available Pets</x-button>
            </div>
        @endif
    </div>
</div>

<style>
.adoption-history-container {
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

.no-applications {
    text-align: center;
    padding: 3rem;
    background: var(--beige-50);
    border-radius: 12px;
    border: 2px dashed var(--gold-300);
}

.no-applications-icon {
    font-size: 4rem;
    color: var(--gold-400);
    margin-bottom: 1rem;
}

.no-applications h3 {
    color: var(--brown-900);
    margin-bottom: 1rem;
}

.no-applications p {
    color: var(--text);
    margin-bottom: 2rem;
}

.btn-primary {
    display: inline-block;
    padding: 0.8rem 1.5rem;
    background: var(--gold-500);
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background: #c19a3a;
    transform: translateY(-1px);
}

.requests-list {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.request-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.request-pet-info {
    display: flex;
    gap: 1rem;
    flex: 1;
}

.request-pet-info .pet-image img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
}

.request-pet-info .pet-details h3 {
    color: var(--brown-900);
    margin-bottom: 0.5rem;
}

.request-pet-info .pet-details p {
    margin-bottom: 0.25rem;
    color: var(--text);
    font-size: 0.9rem;
}

.request-status {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 0.5rem;
}

.status-badge {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.875rem;
}

.status-pending {
    background-color: #fef3c7;
    color: #92400e;
}

.status-approved {
    background-color: #d1fae5;
    color: #065f46;
}

.status-declined {
    background-color: #fee2e2;
    color: #991b1b;
}

.request-date {
    font-size: 0.8rem;
    color: var(--text);
}
</style>
@endsection

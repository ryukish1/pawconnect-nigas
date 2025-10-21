@extends('layouts.app')

@section('title', 'My Adoptions - PawConnect')

@section('content')
<div class="adoption-history-container">
    <div class="adoption-header">
        <h1>My Adoption Applications</h1>
        <p class="adoption-subtitle">Track your adoption applications and their status</p>
    </div>
    
    <div class="adoption-history-content">
        <div class="no-applications">
            <div class="no-applications-icon">
                <i class="fas fa-heart"></i>
            </div>
            <h3>No Applications Yet</h3>
            <p>You haven't submitted any adoption applications yet.</p>
            <x-button variant="primary" size="medium" href="{{ route('pets.index') }}">Browse Available Pets</x-button>
        </div>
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
</style>
@endsection

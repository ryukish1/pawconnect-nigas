<div class="admin-users-container">
    <!-- Header Section -->
    <div class="admin-users-header">
        <h1 class="admin-users-title">Pets Management</h1>
        <p class="admin-users-subtitle">Manage and organize your pet database</p>
    </div>

    @if(session('success'))
        <div class="admin-users-success">
            <div class="admin-users-success-content">
                <svg class="admin-users-success-icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    <!-- Search & Filter Section -->
    <div class="admin-users-search-container">
        <div class="admin-users-search-form">
            <!-- Search Box -->
            <div class="admin-users-search-group">
                <label class="admin-users-search-label">Search Pets</label>
                <div class="admin-users-search-input-container">
                    <svg class="admin-users-search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" 
                           wire:model.lazy="search"
                           placeholder="Search by name, breed, type, or color..."
                           class="admin-users-search-input">
                </div>
            </div>

            <!-- Sort Dropdown -->
            <div class="admin-users-sort-group">
                <label class="admin-users-search-label">Sort By</label>
                <select wire:model="sortBy" class="admin-users-sort-select">
                    <option value="name_asc">Name A-Z</option>
                    <option value="name_desc">Name Z-A</option>
                    <option value="newest">Newest to Oldest</option>
                    <option value="oldest">Oldest to Newest</option>
                </select>
            </div>

            <!-- Add Pet Button -->
            <div class="lg:w-48">
                <label class="admin-users-search-label">&nbsp;</label>
                <button wire:click="$dispatch('open-add-pet')"
                        class="w-full px-4 py-3 bg-green-600 text-white text-sm font-medium rounded-xl border border-green-600 hover:bg-green-700 transition-all duration-200 shadow-sm">
                    + Add Pet
                </button>
            </div>
        </div>
    </div>

    <!-- Desktop Table View -->
    <div class="admin-users-table-container">
        <div class="overflow-x-auto">
            <table class="admin-users-table">
                <thead class="admin-users-table-header">
                    <tr>
                        <th>Pet ID</th>
                        <th>Pet Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Breed</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="admin-users-table-body">
                    @forelse($pets as $pet)
                        <tr class="admin-users-table-row">
                            <td class="admin-users-table-cell admin-users-table-cell-id">{{ $pet->id }}</td>
                            <td class="admin-users-table-cell admin-users-table-cell-name">{{ $pet->pet_name }}</td>
                            <td class="admin-users-table-cell admin-users-table-cell-email">{{ $pet->age }}</td>
                            <td class="admin-users-table-cell admin-users-table-cell-phone">{{ $pet->gender }}</td>
                            <td class="admin-users-table-cell admin-users-table-cell-region">{{ $pet->breed }}</td>
                            <td class="admin-users-table-cell">
                                <span class="admin-users-role-badge">
                                    {{ $pet->type }}
                                </span>
                            </td>
                            <td class="admin-users-table-cell admin-users-table-cell-city">{{ $pet->status }}</td>
                            <td class="admin-users-table-cell admin-users-table-cell-created">{{ $pet->created_at->format('M d, Y') }}</td>
                            <td class="admin-users-table-cell">
                                <div class="admin-users-actions">
                                    <button wire:click="$dispatch('open-edit-pet', { id: {{ $pet->id }} })"
                                        class="admin-users-btn admin-users-btn-edit">
                                        <svg class="admin-users-btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                        Edit
                                    </button>
                                    <button wire:click="$dispatch('openPetDelete', { id: {{ $pet->id }} })"
                                        class="admin-users-btn admin-users-btn-delete">
                                        <svg class="admin-users-btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="admin-users-empty">
                                <div class="flex flex-col items-center">
                                    <svg class="admin-users-empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 12 12 0 0118 0z"></path>
                                    </svg>
                                    <h3 class="admin-users-empty-title">No pets found</h3>
                                    <p class="admin-users-empty-text">Try adjusting your search criteria</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile Card View -->
    <div class="admin-users-mobile-container">
        @forelse($pets as $pet)
            <div class="admin-users-mobile-card">
                <div class="admin-users-mobile-header">
                    <div>
                        <h3 class="admin-users-mobile-name">{{ $pet->pet_name }}</h3>
                        <p class="admin-users-mobile-email">{{ $pet->breed }} • {{ $pet->type }}</p>
                    </div>
                    <span class="admin-users-role-badge">
                        {{ $pet->type }}
                    </span>
                </div>
                
                <div class="admin-users-mobile-info">
                    <div>
                        <span class="admin-users-mobile-info-label">Age:</span>
                        <p class="admin-users-mobile-info-value">{{ $pet->age }}</p>
                    </div>
                    <div>
                        <span class="admin-users-mobile-info-label">Gender:</span>
                        <p class="admin-users-mobile-info-value">{{ $pet->gender }}</p>
                    </div>
                    <div>
                        <span class="admin-users-mobile-info-label">Status:</span>
                        <p class="admin-users-mobile-info-value">{{ $pet->status }}</p>
                    </div>
                    <div>
                        <span class="admin-users-mobile-info-label">Created:</span>
                        <p class="admin-users-mobile-info-value">{{ $pet->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
                
                <div class="admin-users-mobile-actions">
                    <button wire:click="$dispatch('open-edit-pet', { id: {{ $pet->id }} })"
                        class="admin-users-mobile-btn admin-users-btn-edit">
                        <svg class="admin-users-btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit
                    </button>
                    <button wire:click="$dispatch('openPetDelete', { id: {{ $pet->id }} })"
                        class="admin-users-mobile-btn admin-users-btn-delete">
                        <svg class="admin-users-btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Delete
                    </button>
                </div>
            </div>
        @empty
            <div class="admin-users-mobile-card admin-users-empty">
                <svg class="admin-users-empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 12 12 0 0118 0z"></path>
                </svg>
                <h3 class="admin-users-empty-title">No pets found</h3>
                <p class="admin-users-empty-text">Try adjusting your search criteria</p>
            </div>
        @endforelse
    </div>

    <!-- 📄 Pagination -->
    <div class="admin-users-pagination">
        <div class="admin-users-pagination-container">
            <div class="admin-users-pagination-info">
                <span class="admin-users-page-info">
                    Page {{ $pets->currentPage() }} of {{ $pets->lastPage() }}
                </span>
            </div>
            <div class="admin-users-pagination-content">
                {{ $pets->links() }}
            </div>
        </div>
    </div>

    <!-- Mount the Modal Components -->
    @livewire('admin.add-pet-modal')
    @livewire('admin.edit-pet-modal')
    @livewire('admin.delete-pet-modal')
</div>

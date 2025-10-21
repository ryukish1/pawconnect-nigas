<div>
    @if($showModal)
        <!-- Backdrop with blur effect -->
        <div class="fixed inset-0 bg-white bg-opacity-80 backdrop-blur-md flex items-center justify-center z-50">
            <!-- Modal Container -->
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 border border-yellow-200">
                <!-- Modal Header -->
                <div class="bg-yellow-50 px-6 py-4 rounded-t-xl border-b border-yellow-200">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 19.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-lg font-semibold text-gray-900">Delete User</h3>
                            <p class="text-sm text-gray-600">This action cannot be undone</p>
                        </div>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="px-6 py-6">
                    <div class="text-center">
                        <p class="text-gray-700 mb-4">
                            Are you sure you want to delete 
                            <span class="font-semibold text-gray-900">{{ $userName }}</span>?
                        </p>
                        <p class="text-sm text-gray-500">
                            This will permanently remove the user and all associated data.
                        </p>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="bg-gray-50 px-6 py-4 rounded-b-xl flex justify-end space-x-3">
                    <button type="button" wire:click="closeModal"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-yellow-400 transition-colors">
                        Cancel
                    </button>
                    <button type="button" wire:click="confirmDelete"
                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 transition-colors">
                        Delete User
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>

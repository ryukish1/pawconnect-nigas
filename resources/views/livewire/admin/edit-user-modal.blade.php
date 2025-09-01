<div>
    @if($showModal)
        <div class="fixed inset-0 flex items-center justify-center z-50 backdrop-blur-sm">
            <div class="relative bg-white rounded-lg shadow-lg w-full max-w-2xl max-h-[80vh] p-6 border border-gray-300 overflow-y-auto">

                <!-- Close Button -->
                <button type="button" wire:click="closeModal"
                    class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-xl font-bold">
                    &times;
                </button>

                <h2 class="text-xl font-bold mb-6">Edit User</h2>

                <form wire:submit.prevent="save">
                    <!-- First Name -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">First Name</label>
                        <input type="text" wire:model="user.first_name"
                            class="w-full border rounded px-3 py-2">
                        @error('user.first_name') 
                            <span class="text-red-500 text-sm">{{ $message }}</span> 
                        @enderror
                    </div>

                    <!-- Last Name -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Last Name</label>
                        <input type="text" wire:model="user.last_name"
                            value="{{ old('user.last_name', $user->last_name) }}"
                            class="w-full border rounded px-3 py-2">
                        @error('user.last_name') 
                            <span class="text-red-500 text-sm">{{ $message }}</span> 
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" wire:model="user.email"
                            value="{{ old('user.email', $user->email) }}"
                            class="w-full border rounded px-3 py-2">
                        @error('user.email') 
                            <span class="text-red-500 text-sm">{{ $message }}</span> 
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Phone</label>
                        <input type="text" wire:model="user.phone"
                            value="{{ old('user.phone', $user->phone) }}"
                            class="w-full border rounded px-3 py-2">
                        @error('user.phone') 
                            <span class="text-red-500 text-sm">{{ $message }}</span> 
                        @enderror
                    </div>

                    <!-- Role -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Role</label>
                        <input type="text" wire:model="user.role"
                            value="{{ old('user.role', $user->role) }}"
                            class="w-full border rounded px-3 py-2">
                        @error('user.role') 
                            <span class="text-red-500 text-sm">{{ $message }}</span> 
                        @enderror
                    </div>

                    <!-- Region -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Region</label>
                        <input type="text" wire:model="user.region"
                            value="{{ old('user.region', $user->region) }}"
                            class="w-full border rounded px-3 py-2">
                        @error('user.region') 
                            <span class="text-red-500 text-sm">{{ $message }}</span> 
                        @enderror
                    </div>

                    <!-- City -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">City</label>
                        <input type="text" wire:model="user.city"
                            value="{{ old('user.city', $user->city) }}"
                            class="w-full border rounded px-3 py-2">
                        @error('user.city') 
                            <span class="text-red-500 text-sm">{{ $message }}</span> 
                        @enderror
                    </div>

                    <!-- Barangay -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium mb-1">Barangay</label>
                        <input type="text" wire:model="user.barangay"
                            value="{{ old('user.barangay', $user->barangay) }}"
                            class="w-full border rounded px-3 py-2">
                        @error('user.barangay') 
                            <span class="text-red-500 text-sm">{{ $message }}</span> 
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end space-x-2 sticky bottom-0 bg-white pt-4">
                        <button type="button" wire:click="closeModal"
                            class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

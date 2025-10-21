<div>
    @if($showModal)
        <!-- Backdrop with blur effect -->
        <div class="fixed inset-0 bg-white bg-opacity-80 backdrop-blur-md flex items-center justify-center z-50">
            <!-- Modal Container -->
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] mx-4 border border-yellow-200 overflow-hidden" style="font-family: 'Inter', sans-serif;">
                <!-- Modal Header -->
                <div class="bg-yellow-50 px-6 py-4 border-b border-yellow-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-xl font-semibold text-gray-900">Edit User</h3>
                                <p class="text-sm text-gray-600">Update user information</p>
                            </div>
                        </div>
                        <!-- Close Button -->
                        <button type="button" wire:click="closeModal"
                            class="text-gray-400 hover:text-gray-600 text-2xl font-bold transition-colors">
                            &times;
                        </button>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="p-6 overflow-y-auto max-h-[calc(90vh-140px)]">

                    <form wire:submit.prevent="save">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- First Name -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                <input type="text" wire:model="form.first_name"
                                    class="w-full border border-yellow-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors">
                                @error('form.first_name') 
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                                @enderror
                            </div>

                            <!-- Last Name -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                <input type="text" wire:model="form.last_name"
                                    class="w-full border border-yellow-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors">
                                @error('form.last_name') 
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" wire:model="form.email"
                                    class="w-full border border-yellow-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors">
                                @error('form.email') 
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                                <input type="text" wire:model="form.phone"
                                    class="w-full border border-yellow-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors">
                                @error('form.phone') 
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                                @enderror
                            </div>

                            <!-- Role -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                                <select wire:model="form.role"
                                    class="w-full border border-yellow-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors">
                                    <option value="">Select Role</option>
                                    <option value="user">User</option>
                                    <option value="admin">Admin</option>
                                </select>
                                @error('form.role') 
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                                @enderror
                            </div>

                            <!-- Region -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Region</label>
                                <select wire:model.live="form.region" 
                                    class="w-full border border-yellow-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors">
                                    <option value="">Select Region</option>
                                    <option value="130000000">National Capital Region</option>
                                    <option value="010000000">Ilocos Region</option>
                                    <option value="020000000">Cagayan Valley</option>
                                    <option value="030000000">Central Luzon</option>
                                    <option value="040000000">CALABARZON</option>
                                    <option value="050000000">MIMAROPA</option>
                                    <option value="060000000">Bicol Region</option>
                                    <option value="070000000">Western Visayas</option>
                                    <option value="080000000">Central Visayas</option>
                                    <option value="090000000">Eastern Visayas</option>
                                    <option value="100000000">Zamboanga Peninsula</option>
                                    <option value="110000000">Northern Mindanao</option>
                                    <option value="120000000">Davao Region</option>
                                    <option value="130000000">SOCCSKSARGEN</option>
                                    <option value="140000000">Caraga</option>
                                    <option value="150000000">Bangsamoro Autonomous Region in Muslim Mindanao</option>
                                    <option value="160000000">Cordillera Administrative Region</option>
                                </select>
                                @error('form.region') 
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                                @enderror
                            </div>

                            <!-- City -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">City</label>
                                <select wire:model.live="form.city" wire:ignore.self
                                    class="w-full border border-yellow-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors">
                                    <option value="">Select City</option>
                                    @foreach($cities as $city)
                                        <option value="{{ $city['code'] }}">{{ $city['name'] }}</option>
                                    @endforeach
                                </select>
                                @error('form.city') 
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                                @enderror
                            </div>

                            <!-- Barangay -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Barangay</label>
                                <select wire:model.live="form.barangay" wire:ignore.self
                                    class="w-full border border-yellow-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors">
                                    <option value="">Select Barangay</option>
                                    @foreach($barangays as $barangay)
                                        <option value="{{ $barangay['code'] }}">{{ $barangay['name'] }}</option>
                                    @endforeach
                                </select>
                                @error('form.barangay') 
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                                @enderror
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Modal Footer -->
                <div class="bg-gray-50 px-6 py-4 border-t border-yellow-200 flex justify-end space-x-3">
                    <button type="button" wire:click="closeModal"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-yellow-400 transition-colors">
                        Cancel
                    </button>
                    <button type="button" wire:click="save"
                        class="px-4 py-2 text-sm font-medium text-white bg-yellow-600 border border-transparent rounded-lg hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 transition-colors">
                        Save Changes
                    </button>
            </div>
        </div>
    @endif
</div>

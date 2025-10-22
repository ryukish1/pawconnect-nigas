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
                                <h3 class="text-xl font-semibold text-gray-900">Edit Pet</h3>
                                <p class="text-sm text-gray-600">Update pet information</p>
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
                            <!-- Pet Image -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pet Image</label>
                                @if ($form['pet_image'])
                                    <div class="mb-4">
                                        <img src="{{ asset('images/pets/' . $form['pet_image']) }}" 
                                             alt="Pet Image" 
                                             class="w-32 h-32 object-cover rounded-lg border border-yellow-200"
                                             onerror="this.src='{{ asset('images/PET_logo.png') }}'"
                                             loading="lazy">
                                    </div>
                                @endif
                                <input type="file" wire:model="image" class="w-full border border-yellow-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors">
                                @error('image') 
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                                @enderror
                            </div>

                            <!-- Pet Name -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pet Name</label>
                                <input type="text" wire:model="form.pet_name" class="w-full border border-yellow-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors">
                                @error('form.pet_name') 
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                                @enderror
                            </div>

                            <!-- Age -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Age</label>
                                <input type="number" wire:model="form.age" class="w-full border border-yellow-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors">
                                @error('form.age') 
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                                @enderror
                            </div>

                            <!-- Gender -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                                <select wire:model="form.gender" class="w-full border border-yellow-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors">
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                                @error('form.gender') 
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                                @enderror
                            </div>

                            <!-- Type -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                                <select wire:model.live="form.type" class="w-full border border-yellow-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors">
                                    <option value="">Select Type</option>
                                    <option value="dog">Dog</option>
                                    <option value="cat">Cat</option>
                                </select>
                                @error('form.type') 
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                                @enderror
                            </div>

                            <!-- Breed -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Breed</label>
                                <select wire:model.live="form.breed"
                                        class="w-full border border-yellow-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors"
                                        @disabled(!$form['type'] || $loadingBreeds)>
                                    <option value="">Select Breed</option>
                                    @if($loadingBreeds)
                                        <option>Loading breeds...</option>
                                    @else
                                        @foreach($breeds as $breed)
                                            <option value="{{ $breed }}">{{ $breed }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('form.breed') 
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                                @enderror
                            </div>

                            <!-- Color -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Color</label>
                                <input type="text" wire:model="form.color" class="w-full border border-yellow-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors">
                                @error('form.color') 
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                                @enderror
                            </div>

                            <!-- Status -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                <select wire:model="form.status" class="w-full border border-yellow-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors">
                                    <option value="Available">Available</option>
                                    <option value="Adopted">Adopted</option>
                                    <option value="Pending">Pending</option>
                                </select>
                                @error('form.status') 
                                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Description (Optional)</label>
                                <textarea wire:model="form.description" rows="3" class="w-full border border-yellow-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-colors"></textarea>
                                @error('form.description') 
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
        </div>
    @endif
</div>
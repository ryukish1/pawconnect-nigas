<div>
    @if($show)
        <!-- Overlay that only blurs the table/content -->
        <div class="fixed inset-0 z-40 flex items-center justify-center pointer-events-none">
            <!-- The blurred background -->
            <div class="absolute inset-0 backdrop-blur-sm pointer-events-none"></div>
        </div>

        <!-- Modal Card -->
        <div class="fixed z-50 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 
                    bg-white rounded-lg shadow-lg w-1/3 max-h-[80vh] overflow-y-auto p-6 pointer-events-auto">
            
            <!-- Close Button -->
            <button type="button" wire:click="$set('show', false)"
                    class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-xl font-bold">&times;</button>

            <h2 class="text-xl font-bold mb-4">{{ $editingId ? 'Edit Pet' : 'Add Pet' }}</h2>

            <form wire:submit.prevent="save" class="space-y-4">
                <!-- Pet Image -->
                <div>
                    <label class="block text-sm font-semibold">Pet Image *</label>
                    <input type="file" wire:model="pet_image" class="w-full border px-3 py-2 rounded">
                    @error('pet_image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    @if ($pet_image)
                        <img src="{{ $pet_image->temporaryUrl() }}" class="h-32 mt-2 rounded object-cover">
                    @endif
                </div>

                <!-- Name -->
                <div>
                    <label class="block text-sm font-semibold">Name *</label>
                    <input type="text" wire:model="form.pet_name" class="w-full border px-3 py-2 rounded">
                    @error('form.pet_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Age + Gender -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold">Age *</label>
                        <input type="number" wire:model="form.age" class="w-full border px-3 py-2 rounded">
                        @error('form.age') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold">Gender *</label>
                        <select wire:model="form.gender" class="w-full border px-3 py-2 rounded">
                            <option value="">-- Select Gender --</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                        @error('form.gender') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Type -->
                <div>
                    <label class="block text-sm font-semibold">Type *</label>
                    <select wire:model="form.type" class="w-full border px-3 py-2 rounded">
                        <option value="">-- Select Type --</option>
                        <option value="dog">Dog</option>
                        <option value="cat">Cat</option>
                    </select>
                    @error('form.type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Breed -->
<div>
    <label class="block text-sm font-semibold">Breed *</label>
    <select wire:model.defer="form.breed"
            class="w-full border px-3 py-2 rounded"
            @disabled(!$form['type'] || $loadingBreeds)>
        <option value="">-- Select Breed --</option>
        @if($loadingBreeds)
            <option>Loading breeds...</option>
        @else
            @foreach($breeds as $b)
                <option value="{{ $b }}">{{ $b }}</option>
            @endforeach
        @endif
    </select>
    @error('form.breed') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
</div>



                <!-- Color -->
                <div>
                    <label class="block text-sm font-semibold">Color *</label>
                    <input type="text" wire:model="form.color" class="w-full border px-3 py-2 rounded">
                    @error('form.color') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-semibold">Description (optional)</label>
                    <textarea wire:model="form.description" class="w-full border px-3 py-2 rounded"></textarea>
                </div>

                <div class="flex justify-end space-x-2 sticky bottom-0 bg-white pt-4">
                    <button type="button" wire:click="$set('show', false)"
                            class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save</button>
                </div>
            </form>
        </div>
    @endif
</div>

<div>
    @if ($showModal)
        <!-- Overlay -->
        <div class="fixed inset-0 z-40 bg-black/40 backdrop-blur-sm"></div>

        <!-- Modal Container -->
        <div class="fixed inset-0 z-50 flex items-center justify-center">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-6 relative">

                <!-- Header -->
                <h2 class="text-xl font-semibold mb-4">Edit Pet</h2>

                <!-- Current Image Preview -->
                @if ($form['pet_image'])
                    <div class="mb-4">
                        <img src="{{ Storage::url($form['pet_image']) }}" 
                             alt="Pet Image" 
                             class="w-32 h-32 object-cover rounded-lg border">
                    </div>
                @endif

                <!-- Upload new image -->
                <div class="mb-4">
                    <label class="block text-sm font-medium">Upload New Image</label>
                    <input type="file" wire:model="image" class="mt-2 block w-full text-sm">
                    @error('image') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <!-- Pet Form -->
                <div class="space-y-3 max-h-[60vh] overflow-y-auto pr-2">
                    <div>
                        <label class="block text-sm font-medium">Name</label>
                        <input type="text" wire:model.defer="form.pet_name" class="w-full border rounded p-2">
                        @error('form.pet_name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Age</label>
                        <input type="number" wire:model.defer="form.age" class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Gender</label>
                        <input type="text" wire:model.defer="form.gender" class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Breed</label>
                        <input type="text" wire:model.defer="form.breed" class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Color</label>
                        <input type="text" wire:model.defer="form.color" class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Status</label>
                        <input type="text" wire:model.defer="form.status" class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Type</label>
                        <input type="text" wire:model.defer="form.type" class="w-full border rounded p-2">
                        @error('form.type') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Description</label>
                        <textarea wire:model.defer="form.description" class="w-full border rounded p-2"></textarea>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-end mt-6 space-x-3">
                    <button wire:click="close" type="button" 
                            class="px-4 py-2 rounded-lg border bg-gray-200 hover:bg-gray-300">
                        Cancel
                    </button>
                    <button wire:click="save" type="button" 
                            class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                        Save
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>

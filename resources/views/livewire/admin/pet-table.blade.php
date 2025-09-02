<div class="w-full px-6 py-6">

    <h1 class="text-2xl font-bold mb-6">Pets</h1>

    <!-- ✅ Search + Filter -->
    <div class="flex justify-between items-center mb-4 space-x-2">
        <select wire:model="searchBy" class="px-3 py-2 border rounded">
            <option value="pet_name">Pet Name</option>
            <option value="breed">Breed</option>
            <option value="type">Type</option>
        </select>

        <input type="text"
               wire:model.lazy="search"
               placeholder="Search..."
               class="px-3 py-2 border rounded w-1/3">

        <button wire:click="$dispatch('open-add-pet')"
                class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
            + Add Pet
        </button>
    </div>

    <!-- ✅ Table -->
    <div class="overflow-x-auto w-full bg-white shadow-lg rounded-lg">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 border-b text-left text-sm font-semibold">ID</th>
                    <th class="px-4 py-3 border-b text-left text-sm font-semibold">Name</th>
                    <th class="px-4 py-3 border-b text-sm font-semibold">Age</th>
                    <th class="px-4 py-3 border-b text-sm font-semibold">Gender</th>
                    <th class="px-4 py-3 border-b text-sm font-semibold">Breed</th>
                    <th class="px-4 py-3 border-b text-sm font-semibold">Type</th>
                    <th class="px-4 py-3 border-b text-sm font-semibold">Status</th>
                    <th class="px-4 py-3 border-b text-sm font-semibold">Created</th>
                    <th class="px-4 py-3 border-b text-sm font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pets as $pet)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border-b text-sm">{{ $pet->id }}</td>
                        <td class="px-4 py-2 border-b text-sm">{{ $pet->pet_name }}</td>
                        <td class="px-4 py-2 border-b text-sm">{{ $pet->age }}</td>
                        <td class="px-4 py-2 border-b text-sm">{{ $pet->gender }}</td>
                        <td class="px-4 py-2 border-b text-sm">{{ $pet->breed }}</td>
                        <td class="px-4 py-2 border-b text-sm capitalize">{{ $pet->type }}</td>
                        <td class="px-4 py-2 border-b text-sm">{{ $pet->status }}</td>
                        <td class="px-4 py-2 border-b text-sm">{{ $pet->created_at->format('M d, Y') }}</td>
                        <td class="px-4 py-2 border-b text-sm space-x-2">
                            <button wire:click="$dispatch('open-edit-pet', { id: {{ $pet->id }} })"
    class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
    Edit
</button>

                            <button wire:click="delete({{ $pet->id }})"
                                onclick="return confirm('Delete this pet?')"
                                class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-4 py-4 text-center text-gray-500">No pets found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- 📄 Pagination -->
    <div class="mt-4">
        {{ $pets->links() }}
    </div>

    <!-- Mount the Modal Component -->
    @livewire('admin.add-pet-modal')
    
@livewire('admin.edit-pet-modal')
</div>

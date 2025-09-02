<div class="w-full px-6 py-6">

    <h1 class="text-2xl font-bold mb-6">Users</h1>

    @if(session('success'))
        <div class="mb-4 px-4 py-2 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- 🔎 Search + Filter -->
    <div class="flex justify-between items-center mb-4 space-x-2">
    <!-- Dropdown -->
    <select wire:model="searchBy" class="px-3 py-2 border rounded">
        <option value="name">Name</option>
        <option value="phone">Phone</option>
        <option value="email">Email</option>
        <option value="created_at">Created At</option>
    </select>

    <!-- Search Box -->
    <input type="text" 
       wire:model.lazy="search"
       placeholder="Search..."
       class="px-3 py-2 border rounded w-1/3">
       </div>

    <div class="overflow-x-auto w-full bg-white shadow-lg rounded-lg">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 border-b text-left text-sm font-semibold">User ID</th>
                    <th class="px-4 py-3 border-b text-left text-sm font-semibold">Full Name</th>
                    <th class="px-4 py-3 border-b text-left text-sm font-semibold">Email</th>
                    <th class="px-4 py-3 border-b text-left text-sm font-semibold">Role</th>
                    <th class="px-4 py-3 border-b text-left text-sm font-semibold">Phone</th>
                    <th class="px-4 py-3 border-b text-left text-sm font-semibold">Region</th>
                    <th class="px-4 py-3 border-b text-left text-sm font-semibold">City</th>
                    <th class="px-4 py-3 border-b text-left text-sm font-semibold">Barangay</th>
                    <th class="px-4 py-3 border-b text-left text-sm font-semibold">Created</th>
                    <th class="px-4 py-3 border-b text-left text-sm font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border-b text-sm">{{ $user->id }}</td>
                        <td class="px-4 py-2 border-b text-sm">{{ $user->first_name }} {{ $user->last_name }}</td>
                        <td class="px-4 py-2 border-b text-sm">{{ $user->email }}</td>
                        <td class="px-4 py-2 border-b text-sm capitalize">{{ $user->role }}</td>
                        <td class="px-4 py-2 border-b text-sm">{{ $user->phone }}</td>
                        <td class="px-4 py-2 border-b text-sm">{{ $user->region }}</td>
                        <td class="px-4 py-2 border-b text-sm">{{ $user->city }}</td>
                        <td class="px-4 py-2 border-b text-sm">{{ $user->barangay }}</td>
                        <td class="px-4 py-2 border-b text-sm">{{ $user->created_at->format('M d, Y') }}</td>
                        <td class="px-4 py-2 border-b text-sm space-x-2">
                            <button wire:click="edit({{ $user->id }})"
                                class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Edit
                            </button>

                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700"
                                    onclick="return confirm('Delete this user?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="px-4 py-4 text-center text-gray-500">
                            No users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- 📄 Pagination -->
    <div class="mt-4">
        {{ $users->links() }}
    </div>

    {{-- Modal component --}}
    @livewire('admin.edit-user-modal')
</div>

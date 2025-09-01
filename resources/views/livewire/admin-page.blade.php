<div>
    @if($page === 'dashboard')
        <h1 class="text-2xl font-bold mb-4">Dashboard</h1>
        <p>Welcome to the admin dashboard!</p>

    @elseif($page === 'users')
        <h1 class="text-2xl font-bold mb-4">Users</h1>
        <p class="mb-4">Manage users here.</p>

        <!-- Users Table -->
        <table class="w-full bg-white shadow rounded">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach(\App\Models\User::all() as $user)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ $user->id }}</td>
                        <td class="px-4 py-2">{{ $user->name }}</td>
                        <td class="px-4 py-2">{{ $user->email }}</td>
                        <td class="px-4 py-2">
                            <button wire:click="$dispatch('openUserEdit', { id: {{ $user->id }} })"
                                class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Edit
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Include the Livewire Modal -->
        <livewire:edit-user-modal />

    @elseif($page === 'pets')
        <h1 class="text-2xl font-bold mb-4">Pets</h1>
        <p>Manage pets here.</p>
    @endif
</div>

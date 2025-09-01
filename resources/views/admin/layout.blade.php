<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pawconnect | Admin</title>

    {{-- Laravel Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Livewire v3 Styles --}}
    @livewireStyles
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="flex items-center justify-between bg-white px-6 py-4 shadow">
        <a href="{{ url('/home') }}" class="flex items-center space-x-2">
            <img src="{{ asset('images/PET_logo.png') }}" alt="Logo" class="h-8 w-8">
            <span class="font-bold text-lg">Pawconnect | Admin</span>
        </a>

        <div class="flex space-x-6">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600">Dashboard</a>
            <a href="{{ route('admin.users') }}" class="hover:text-blue-600">Users</a>
            <a href="{{ route('admin.pets') }}" class="hover:text-blue-600">Pets</a>

            <!-- Logout (POST form, styled as link) -->
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="hover:text-red-600">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Content -->
    <main class="p-6">
        @yield('content')
    </main>

    {{-- Livewire v3 Scripts --}}
    @livewireScripts
</body>
</html>
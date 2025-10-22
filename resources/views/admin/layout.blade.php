<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pawconnect | Admin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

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
            <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600 {{ request()->routeIs('admin.dashboard') ? 'text-blue-600 font-semibold' : '' }}">Dashboard</a>
            <a href="{{ route('admin.users') }}" class="hover:text-blue-600 {{ request()->routeIs('admin.users') ? 'text-blue-600 font-semibold' : '' }}">Users</a>
            <a href="{{ route('admin.pets') }}" class="hover:text-blue-600 {{ request()->routeIs('admin.pets') ? 'text-blue-600 font-semibold' : '' }}">Pets</a>
            <a href="{{ route('admin.adoptions') }}" class="hover:text-blue-600 {{ request()->routeIs('admin.adoptions*') ? 'text-blue-600 font-semibold' : '' }}">Adoption Requests</a>

            <!-- Logout Button -->
            <button type="button" onclick="openLogoutModal()" class="hover:text-red-600">
                Logout
            </button>
        </div>
    </nav>

    <!-- Content -->
    <main class="p-6">
        @yield('content')
    </main>

    <!-- ===== LOGOUT CONFIRMATION MODAL ===== -->
    <div id="logoutModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Confirm Logout</h2>
                <span class="close" onclick="closeLogoutModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="logout-content">
                    <div class="logout-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#d6ad42" stroke-width="2">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16,17 21,12 16,7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                    </div>
                    <h3>Are you sure you want to logout?</h3>
                    <p>You'll need to sign in again to access your admin dashboard.</p>
                </div>
                <div class="modal-actions">
                    <button type="button" onclick="closeLogoutModal()" class="btn btn--secondary">Cancel</button>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn--primary">Yes, Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Styles -->
    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #e5e5e5;
            background: #f9fafb;
            border-radius: 12px 12px 0 0;
        }

        .modal-header h2 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1f2937;
            margin: 0;
        }

        .close {
            color: #6b7280;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close:hover {
            color: #374151;
        }

        .modal-body {
            padding: 2rem;
        }

        .logout-content {
            text-align: center;
            padding: 1rem 0;
        }

        .logout-icon {
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .logout-content h3 {
            color: #1f2937;
            font-size: 1.5rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .logout-content p {
            color: #6b7280;
            font-size: 1rem;
            line-height: 1.5;
            margin-bottom: 0;
        }

        .modal-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            padding: 1.5rem 2rem;
            border-top: 1px solid #e5e5e5;
            background: #f9fafb;
            border-radius: 0 0 12px 12px;
        }

        .btn {
            min-width: 120px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
        }

        .btn--secondary {
            background: #e5e7eb;
            color: #374151;
            border: 2px solid #e5e7eb;
        }

        .btn--secondary:hover {
            background: #d1d5db;
            border-color: #d1d5db;
            transform: translateY(-1px);
        }

        .btn--primary {
            background: #d6ad42;
            color: white;
            border: 2px solid #d6ad42;
        }

        .btn--primary:hover {
            background: #c19a3a;
            border-color: #c19a3a;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(214, 173, 66, 0.3);
        }

        /* Responsive */
        @media (max-width: 720px) {
            .logout-content {
                padding: 1.5rem 0;
            }
            
            .logout-content h3 {
                font-size: 1.3rem;
            }
            
            .logout-content p {
                font-size: 0.95rem;
            }
            
            .modal-actions {
                flex-direction: column;
                padding: 1rem 1.5rem;
            }
            
            .modal-actions .btn {
                width: 100%;
                min-width: auto;
            }
        }
    </style>

    <!-- JavaScript -->
    <script>
        // Logout Modal Functions
        function openLogoutModal() {
            const modal = document.getElementById('logoutModal');
            if (modal) {
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden'; // Prevent background scrolling
            }
        }

        function closeLogoutModal() {
            const modal = document.getElementById('logoutModal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto'; // Restore scrolling
            }
        }

        // Close modal when clicking outside of it
        window.onclick = function(event) {
            const logoutModal = document.getElementById('logoutModal');
            if (event.target === logoutModal) {
                closeLogoutModal();
            }
        }
    </script>

    {{-- Livewire v3 Scripts --}}
    @livewireScripts
</body>
</html>
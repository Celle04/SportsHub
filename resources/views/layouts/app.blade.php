<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'SNNHS Sports Activity Hub')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body data-page="@yield('page', 'dashboard')">

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="flex flex-col flex-grow">
            <div class="p-6 flex items-center justify-center space-x-2 border-b border-indigo-700">
                <img src="{{ asset('img/snnhslogo.png') }}" alt="Logo" class="rounded-full">
            </div>

            <nav class="flex-grow py-4 space-y-2 text-sm font-medium">
                <a href="{{ route('dashboard') }}" 
                   class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }} flex items-center px-6 py-3 transition duration-150 ease-in-out hover:bg-indigo-700">
                    <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3"></i> Dashboard
                </a>

                <a href="{{ route('teams.index') }}" 
                   class="nav-item {{ request()->routeIs('teams.*') ? 'active' : '' }} flex items-center px-6 py-3 transition duration-150 ease-in-out hover:bg-indigo-700">
                    <i data-lucide="users" class="w-5 h-5 mr-3"></i> Teams
                </a>

                <a href="{{ route('events.index') }}" 
                   class="nav-item {{ request()->routeIs('events.*') ? 'active' : '' }} flex items-center px-6 py-3 transition duration-150 ease-in-out hover:bg-indigo-700">
                    <i data-lucide="calendar" class="w-5 h-5 mr-3"></i> Events
                </a>

                <a href="{{ route('participants.index') }}" 
                   class="nav-item {{ request()->routeIs('participants.*') ? 'active' : '' }} flex items-center px-6 py-3 transition duration-150 ease-in-out hover:bg-indigo-700">
                    <i data-lucide="user-check" class="w-5 h-5 mr-3"></i> Participants
                </a>

                <a href="{{ route('admin_profile.index') }}" 
                class="nav-item {{ request()->routeIs('admin_profile.*') ? 'active' : '' }} flex items-center px-6 py-3 transition duration-150 ease-in-out hover:bg-indigo-700">
                    <i data-lucide="user" class="w-5 h-5 mr-3"></i> Admin Profile
                </a>

            </nav>
        </div>

       
        </div>
    </div>

        <!-- Main content wrapper -->
    <div class="main-content-wrapper scroll-container overflow-y-auto">

        <header class="w-full bg-white h-16 shadow-md flex items-center justify-between px-8 z-20 sticky top-0">
            <h1 class="text-lg font-bold text-gray-800">SNNHS SPORTS ACTIVITY HUB ADMIN</h1>

            <div class="flex items-center space-x-4">
                <i data-lucide="bell" class="w-6 h-6 text-indigo-600 cursor-pointer"></i>

                <div class="relative">
                <!-- Trigger -->
                <button id="profileMenuBtn" 
                    class="flex items-center space-x-2 cursor-pointer group focus:outline-none">
                    
                    <img class="h-8 w-8 rounded-full object-cover" 
                        src="{{ asset('img/snnhslogo.png') }}" alt="Admin Profile">

                    <span class="text-sm font-medium text-gray-700">Admin</span>

                    <i data-lucide="chevron-down" class="w-4 h-4 text-gray-500 transition"></i>
                </button>

                <!-- Dropdown Menu -->
                <div id="profileDropdown" 
                    class="hidden absolute right-0 mt-2 w-40 bg-white shadow-lg rounded-lg py-2 text-sm">

                    <a href="{{ route('admin_profile.index') }}" 
                    class="block px-4 py-2 hover:bg-gray-100">Profile</a>

                    <button onclick="alert('Settings coming soon!')" 
                            class="block text-left w-full px-4 py-2 hover:bg-gray-100">
                        Settings
                    </button>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="block text-left w-full px-4 py-2 hover:bg-gray-100 text-red-600">
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            </div>
        </header>

        <main id="content-area" class="p-8 flex-grow">
            {{-- Dynamic content here --}}
            
            @yield('content')
        </main>

    </div>

    <!-- Custom Script -->
    <script src="{{ asset('js/events.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script> 

    <script>
        lucide.createIcons();
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Spa Alexandria</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        if (localStorage.getItem('darkMode') === 'enabled') {
            document.documentElement.classList.add('dark');
        }
        tailwind.config = { darkMode: 'class' }
    </script>
    
    @stack('styles')
</head>
<body class="bg-gray-100 dark:bg-gray-900 min-h-screen flex transition-colors duration-300">
    
    <!-- Sidebar -->
    <div class="w-64 bg-teal-800 dark:bg-teal-950 min-h-screen text-white flex flex-col transition-colors">
        <div class="p-4 font-bold text-xl border-b border-teal-700">
            Spa Admin
        </div>
        
        <nav class="mt-4 flex-grow space-y-1">
            <a href="{{ route('admin-dashboard') }}" 
               class="block px-4 py-3 {{ request()->routeIs('admin-dashboard') ? 'bg-teal-700' : 'hover:bg-teal-700' }} transition rounded-r-lg">
                Dashboard
            </a>
            <a href="{{ route('admin.users.index') }}" 
               class="block px-4 py-3 {{ request()->routeIs('admin.users.*') ? 'bg-teal-700' : 'hover:bg-teal-700' }} transition rounded-r-lg">
                User Management
            </a>
            <a href="{{ route('admin.schedule.management') }}" 
            class="block px-4 py-3 {{ request()->routeIs('admin.schedule*') ? 'bg-teal-700' : 'hover:bg-teal-700' }} transition rounded-r-lg">
                Schedule Management
            </a>
            <a href="{{ route('admin.services.index') }}" 
               class="block px-4 py-3 {{ request()->routeIs('admin.services*') ? 'bg-teal-700' : 'hover:bg-teal-700' }} transition rounded-r-lg">
                Services
            </a>
            <button onclick="openSettingsModal()" 
                    class="w-full text-left px-4 py-3 hover:bg-teal-700 transition rounded-r-lg">
                Settings
            </button>
        </nav>

        <div class="p-4 border-t border-teal-700">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left hover:bg-teal-700 text-red-300 px-4 py-3 rounded-r-lg transition">
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-6 overflow-y-auto">
        @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded">
            {{ session('success') }}
        </div>
        @endif
        
        @if(session('error'))
        <div class="mb-4 p-4 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 rounded">
            {{ session('error') }}
        </div>
        @endif
        
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>
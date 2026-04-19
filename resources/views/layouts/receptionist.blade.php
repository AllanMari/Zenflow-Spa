<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Receptionist') - Spa Alexandria</title>
    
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
    
    <div class="w-64 bg-teal-800 dark:bg-teal-950 min-h-screen text-white flex flex-col transition-colors">
        <div class="p-4 font-bold text-xl border-b border-teal-700">Spa Reception</div>
        
        <nav class="mt-4 flex-grow">
            <a href="{{ route('receptionist.dashboard') }}" 
               class="block p-4 {{ request()->routeIs('receptionist.dashboard') ? 'bg-teal-700' : 'hover:bg-teal-700' }}">
                Dashboard
            </a>
            
            <a href="{{ route('receptionist.pending') }}" 
               class="block p-4 {{ request()->routeIs('receptionist.pending') ? 'bg-teal-700' : 'hover:bg-teal-700' }} flex justify-between items-center">
                Pending Bookings
                @if(isset($stats['pending']) && $stats['pending'] > 0)
                <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">{{ $stats['pending'] }}</span>
                @endif
            </a>

            <a href="{{ route('receptionist.sales') }}" 
               class="block p-4 {{ request()->routeIs('receptionist.sales') ? 'bg-teal-700' : 'hover:bg-teal-700' }}">
                Sales Log
            </a>
            
            <a href="{{ route('receptionist.schedules') }}" 
               class="block p-4 {{ request()->routeIs('receptionist.schedules') ? 'bg-teal-700' : 'hover:bg-teal-700' }}">
                Staff Schedules
            </a>
            
            <a href="{{ route('booking.wizard') }}" target="_blank" class="block p-4 hover:bg-teal-700">Walk-in Booking</a>
        </nav>

        <div class="p-4 border-t border-teal-700">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left hover:bg-teal-700 text-red-300 transition px-4 py-2 rounded">
                    Logout
                </button>
            </form>
        </div>
    </div>

    <div class="flex-1 p-6 overflow-y-auto">
        @if(session('success'))
        <div id="success-notification" class="mb-4 p-4 rounded-lg shadow border-l-4 border-l-teal-500 bg-white dark:bg-gray-800 flex items-center gap-3">
            <span class="font-medium text-sm text-gray-800 dark:text-white">{{ session('success') }}</span>
        </div>
        @endif

        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>
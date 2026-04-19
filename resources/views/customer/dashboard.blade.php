<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        if (localStorage.getItem('darkMode') === 'enabled') {
            document.documentElement.classList.add('dark');
        }
        tailwind.config = { darkMode: 'class' }
    </script>
</head>

<body class="bg-gray-100 dark:bg-gray-900 min-h-screen flex transition-colors duration-300">

<!-- SIDEBAR -->
<div class="w-64 bg-teal-800 dark:bg-teal-950 min-h-screen text-white flex flex-col">

    <div class="p-4 font-bold text-xl border-b border-teal-700">
        Spa Customer
    </div>

    <nav class="mt-4 flex-grow space-y-1">

        <a href="{{ route('customer-dashboard') }}"
           class="block px-4 py-3 bg-teal-700 rounded-r-lg">
            Dashboard
        </a>

        <a href="#"
           class="block px-4 py-3 hover:bg-teal-700 transition rounded-r-lg">
            My Appointments
        </a>

        <a href="{{ route('booking.wizard') }}"
           class="block px-4 py-3 hover:bg-teal-700 transition rounded-r-lg">
            Book Service
        </a>

        <a href="#"
           class="block px-4 py-3 hover:bg-teal-700 transition rounded-r-lg">
            My Profile
        </a>
    </nav>

    <div class="p-4 border-t border-teal-700">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="w-full text-left hover:bg-teal-700 text-red-300 px-4 py-3 rounded-r-lg transition">
                Logout
            </button>
        </form>
    </div>
</div>

<!-- MAIN -->
<div class="flex-1 p-6">

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded shadow p-6">

        <h1 class="text-3xl font-bold text-teal-600 dark:text-teal-400">
            Customer Dashboard
        </h1>

        <p class="mt-2 text-gray-600 dark:text-gray-300">
            Welcome, {{ auth()->user()->first_name }}!
        </p>

        {{-- ================= SAFE CUSTOMER FETCH (FIXED) ================= --}}
        @php
        $userId = auth()->id();

        $customer = \App\Models\Customer::where('user_id', $userId)->first();

        $appointments = collect();
        $latest = null;

        if ($customer) {
            $appointments = \App\Models\Appointment::with('services')
                ->where('customer_id', $customer->id)
                ->orderBy('appointment_date', 'desc')
                ->orderBy('start_time', 'desc')
                ->get();

            $latest = $appointments->first();
        }
    @endphp

        {{-- ================= CURRENT BOOKING STATUS ================= --}}
        @if($latest)
        <div class="mt-6 p-4 bg-teal-50 dark:bg-gray-700 rounded border-l-4
            {{ $latest->status === 'pending' ? 'border-orange-500' : 'border-green-500' }}">

            <h2 class="font-semibold text-teal-700 dark:text-teal-300">
                Current Booking Status
            </h2>

            <p class="text-sm text-gray-700 dark:text-gray-300 mt-1">
                {{ $latest->services->pluck('name')->join(', ') }}
            </p>

            <p class="text-sm mt-1 text-gray-600 dark:text-gray-300">
                Status:
                <span class="font-bold">
                    {{ strtoupper($latest->status) }}
                </span>
            </p>

            <p class="text-xs text-gray-500 mt-1">
                {{ \Carbon\Carbon::parse($latest->appointment_date)->format('M d, Y') }}
                at
                {{ \Carbon\Carbon::parse($latest->start_time)->format('g:i A') }}
            </p>

            <p class="text-xs mt-2 text-gray-500 dark:text-gray-400">
                @if($latest->status === 'pending')
                    ⏳ Waiting for receptionist confirmation
                @elseif($latest->status === 'confirmed')
                    ✅ Your booking is confirmed
                @else
                    ℹ️ Status: {{ $latest->status }}
                @endif
            </p>

        </div>
        @endif

        {{-- ================= QUICK ACTIONS ================= --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">

            <a href="{{ route('booking.wizard') }}"
               class="p-4 bg-teal-50 dark:bg-gray-700/50 rounded shadow hover:bg-teal-100 dark:hover:bg-gray-600 transition">
                <h2 class="font-semibold text-teal-800 dark:text-teal-300">
                    Book Appointment
                </h2>
                <p class="text-sm text-gray-700 dark:text-gray-400">
                    Schedule a new spa service.
                </p>
            </a>

            <a href="#"
               class="p-4 bg-teal-50 dark:bg-gray-700/50 rounded shadow hover:bg-teal-100 dark:hover:bg-gray-600 transition">
                <h2 class="font-semibold text-teal-800 dark:text-teal-300">
                    My Appointments
                </h2>
                <p class="text-sm text-gray-700 dark:text-gray-400">
                    View your bookings.
                </p>
            </a>

            <a href="#"
               class="p-4 bg-teal-50 dark:bg-gray-700/50 rounded shadow hover:bg-teal-100 dark:hover:bg-gray-600 transition">
                <h2 class="font-semibold text-teal-800 dark:text-teal-300">
                    My Profile
                </h2>
                <p class="text-sm text-gray-700 dark:text-gray-400">
                    Update personal info.
                </p>
            </a>

        </div>

        {{-- ================= RECENT BOOKINGS ================= --}}
        <div class="mt-8">

            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">
                My Recent Bookings
            </h2>

            @if($appointments->isEmpty())

                <p class="text-gray-500 dark:text-gray-400">
                    No bookings yet.
                    <a href="{{ route('booking.wizard') }}" class="text-teal-600 hover:underline">
                        Book your first appointment
                    </a>
                </p>

            @else

                <div class="space-y-3">

                    @foreach($appointments as $appointment)
                        <div class="flex justify-between items-center p-4 bg-gray-50 dark:bg-gray-700/50 rounded border-l-4
                            {{ $appointment->status === 'confirmed'
                                ? 'border-green-500'
                                : ($appointment->status === 'pending'
                                    ? 'border-orange-500'
                                    : 'border-gray-400') }}">

                            <div>

                                <p class="font-medium text-gray-800 dark:text-gray-200">
                                    {{ $appointment->services->pluck('name')->join(', ') }}
                                </p>

                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}
                                    at
                                    {{ \Carbon\Carbon::parse($appointment->start_time)->format('g:i A') }}
                                </p>

                                <span class="text-xs px-2 py-1 rounded mt-1 inline-block
                                    {{ $appointment->status === 'confirmed'
                                        ? 'bg-green-100 text-green-700'
                                        : ($appointment->status === 'pending'
                                            ? 'bg-orange-100 text-orange-700'
                                            : 'bg-gray-200 text-gray-700') }}">
                                    {{ ucfirst($appointment->status) }}
                                </span>

                            </div>

                            <span class="font-bold text-teal-600">
                                ₱{{ number_format($appointment->total_price, 2) }}
                            </span>

                        </div>
                    @endforeach

                </div>

            @endif

        </div>

    </div>
</div>

</body>
</html>
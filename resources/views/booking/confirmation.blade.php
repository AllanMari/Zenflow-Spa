<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>

    <!-- DARK MODE INIT (NO FLASH) -->
    <script>
        if (localStorage.getItem('darkMode') === 'enabled') {
            document.documentElement.classList.add('dark');
        }
        tailwind.config = { darkMode: 'class' }
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 dark:bg-gray-900 min-h-screen flex items-center justify-center transition-colors">

<div class="w-full max-w-4xl bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6 lg:p-10 transition-colors">

    <!-- HEADER -->
    <div class="text-center mb-8">
        <h1 class="text-3xl lg:text-4xl font-bold text-teal-600 dark:text-teal-400">
            Booking Received
        </h1>

        <p class="text-gray-600 dark:text-gray-300 mt-2">
            Status:
            <span class="text-orange-500 font-semibold">Pending Confirmation</span>
        </p>
    </div>

    <!-- GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- LEFT INFO -->
        <div class="p-5 bg-gray-50 dark:bg-gray-700 rounded-lg">

            <!-- REFERENCE NUMBER -->
            <p class="text-sm text-gray-500 dark:text-gray-300">Reference Number</p>
            <p class="text-xl font-bold text-gray-900 dark:text-white mb-4">
                #{{ $appointment->reference_no ?? 'SPA-' . str_pad($appointment->id, 6, '0', STR_PAD_LEFT) }}
            </p>

            <!-- DATE & TIME -->
            <p class="text-sm text-gray-500 dark:text-gray-300">Date & Time</p>
            <p class="text-gray-900 dark:text-white mb-4">
                {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('F d, Y') }}
                at
                {{ \Carbon\Carbon::parse($appointment->start_time)->format('g:i A') }}
            </p>

            <!-- SERVICES -->
            <p class="text-sm text-gray-500 dark:text-gray-300">Services</p>
            <p class="text-gray-900 dark:text-white mb-4">
                {{ $appointment->services->pluck('name')->join(', ') }}
            </p>

            <!-- TOTAL -->
            <p class="text-sm text-gray-500 dark:text-gray-300">Total</p>
            <p class="text-xl font-bold text-teal-600 dark:text-teal-400">
                ₱{{ number_format($appointment->total_price, 2) }}
            </p>

        </div>

        <!-- RIGHT INFO -->
        <div class="p-5 bg-teal-50 dark:bg-gray-700 rounded-lg">

            <h2 class="text-teal-700 dark:text-teal-300 font-semibold mb-3">
                What happens next?
            </h2>

            <ul class="text-sm text-gray-700 dark:text-gray-300 space-y-2">
                <li>✔ Receptionist will review your booking</li>
                <li>✔ You will receive a confirmation call</li>
                <li>✔ Appointment will be approved</li>
                <li>✔ Final schedule will be assigned</li>
            </ul>

            <div class="mt-6 text-sm text-gray-600 dark:text-gray-300">
                Please keep your phone available for confirmation.
            </div>

        </div>
    </div>

    <!-- BUTTONS -->
    <div class="mt-8 space-y-3">

        <a href="{{ route('booking.wizard') }}"
           class="block w-full bg-teal-600 text-white py-3 rounded-lg hover:bg-teal-700 transition text-center">
            Book Another Appointment
        </a>

        @auth
        <a href="{{ route('customer-dashboard') }}"
           class="block w-full border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 py-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition text-center">
            Go to Dashboard
        </a>
        @else
        <a href="{{ route('login') }}"
           class="block w-full border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 py-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition text-center">
            Login to Track Booking
        </a>
        @endauth

    </div>

</div>

</body>
</html>
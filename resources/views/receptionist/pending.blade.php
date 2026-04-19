@extends('layouts.receptionist')

@section('title', 'Pending Bookings')

@section('content')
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

@if($errors->any())
<div class="mb-4 p-4 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 rounded">
    <ul class="list-disc list-inside text-sm">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="bg-white dark:bg-gray-800 rounded shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-teal-600 dark:text-teal-400">Pending Bookings</h1>
        <span class="bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-300 px-3 py-1 rounded-full text-sm">
            {{ $appointments->count() }} pending
        </span>
    </div>

    <p class="text-gray-600 dark:text-gray-400 mb-6">
        Call customers to confirm their appointments, then click "Confirm" to finalize.
    </p>

    @if($appointments->isEmpty())
        <div class="text-center py-12 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-gray-500 dark:text-gray-400">No pending bookings. All caught up!</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($appointments as $appointment)
            <div class="border-2 border-orange-200 dark:border-orange-900 bg-orange-50 dark:bg-orange-900/20 rounded-lg p-6">
                <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start gap-4 mb-4">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <span class="bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-300 text-xs px-2 py-1 rounded font-medium">
                                PENDING
                            </span>
                            <span class="text-gray-500 dark:text-gray-400 text-sm">
                                #{{ $appointment->id }}
                            </span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-800 dark:text-gray-200">
                            {{ $appointment->customer->full_name }}
                        </h3>
                        
                        <p class="text-gray-600 dark:text-gray-400 mt-1">
                            📞 {{ $appointment->customer->phone_number }}
                        </p>
                        
                        @if($appointment->customer->email)
                        <p class="text-gray-500 dark:text-gray-500 text-sm">
                            ✉️ {{ $appointment->customer->email }}
                        </p>
                        @endif
                    </div>

                    <div class="text-left lg:text-right">
                        <p class="text-lg font-semibold text-teal-600 dark:text-teal-400">
                            {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('F d, Y') }}
                        </p>
                        <p class="text-gray-600 dark:text-gray-400">
                            {{ \Carbon\Carbon::parse($appointment->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($appointment->end_time)->format('g:i A') }}
                        </p>
                        <p class="text-sm text-gray-500 dark:text-gray-500 mt-1">
                            {{ $appointment->services->sum('duration_minutes') }} minutes
                        </p>
                    </div>
                </div>

                <!-- Services -->
                <div class="mb-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Services:</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($appointment->services as $service)
                        <span class="bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 px-3 py-1 rounded text-sm">
                            {{ $service->name }} (₱{{ number_format($service->pivot->price_at_booking, 2) }})
                        </span>
                        @endforeach
                    </div>
                    <p class="mt-2 font-bold text-gray-800 dark:text-gray-200">
                        Total: ₱{{ number_format($appointment->total_price, 2) }}
                    </p>
                </div>

                <!-- Confirm Form with Payment -->
                <form action="{{ route('receptionist.confirm', $appointment) }}" method="POST" class="border-t border-orange-200 dark:border-orange-900 pt-4">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <!-- Staff -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Assign Staff <span class="text-red-500">*</span>
                            </label>
                            <select name="staff_id" required 
                                    class="w-full border border-gray-300 dark:border-gray-600 rounded p-2 dark:bg-gray-700 dark:text-white">
                                <option value="">Select Staff</option>
                                @foreach(\App\Models\User::whereHas('roles', function($q) { 
                                    $q->where('name', 'staff'); 
                                })->get() as $staff)
                                    <option value="{{ $staff->id }}" 
                                        {{ $appointment->user_id == $staff->id ? 'selected' : '' }}>
                                        {{ $staff->full_name }}
                                        @if($staff->services->intersect($appointment->services)->count() == $appointment->services->count())
                                            ✓ (All services)
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Payment Method -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Payment Method <span class="text-red-500">*</span>
                            </label>
                            <select name="payment_method" required
                                    class="w-full border border-gray-300 dark:border-gray-600 rounded p-2 dark:bg-gray-700 dark:text-white">
                                <option value="cash">Cash</option>
                                <option value="card">Card</option>
                                <option value="gcash">GCash</option>
                                <option value="paymaya">PayMaya</option>
                                <option value="bank_transfer">Bank Transfer</option>
                            </select>
                        </div>

                        <!-- Payment Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Payment Type <span class="text-red-500">*</span>
                            </label>
                            <select name="payment_type" required
                                    class="w-full border border-gray-300 dark:border-gray-600 rounded p-2 dark:bg-gray-700 dark:text-white">
                                <option value="full">Full Payment</option>
                                <option value="deposit">Deposit Only</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <!-- Amount -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Amount (₱) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="amount" step="0.01" min="0" required
                                   value="{{ $appointment->total_price }}"
                                   class="w-full border border-gray-300 dark:border-gray-600 rounded p-2 dark:bg-gray-700 dark:text-white">
                        </div>

                        <!-- Notes -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Notes (optional)
                            </label>
                            <input type="text" name="notes" placeholder="Customer requests, etc."
                                   class="w-full border border-gray-300 dark:border-gray-600 rounded p-2 dark:bg-gray-700 dark:text-white">
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button type="submit" 
                                class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2 rounded transition flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Confirm Booking
                        </button>
                        
                        <a href="tel:{{ $appointment->customer->phone_number }}" 
                           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            Call Customer
                        </a>
                    </div>
                </form>

                <!-- Cancel Form (separate, not nested) -->
                <div class="mt-3">
                    <form action="{{ route('receptionist.cancel', $appointment) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" 
                                onclick="return confirm('Are you sure you want to cancel this booking?')"
                                class="bg-red-100 hover:bg-red-200 text-red-700 dark:bg-red-900/30 dark:text-red-300 px-4 py-2 rounded transition">
                            Cancel Booking
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
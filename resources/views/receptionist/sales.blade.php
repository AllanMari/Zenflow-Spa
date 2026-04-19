@extends('layouts.receptionist')

@section('title', 'Sales Log')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded shadow p-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <h1 class="text-3xl font-bold text-teal-600 dark:text-teal-400">Sales Log</h1>
        <div class="text-right">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Collected</p>
            <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">₱{{ number_format($total, 2) }}</p>
        </div>
    </div>

    <form method="GET" class="mb-6 flex gap-2">
        <input type="date" name="date" value="{{ request('date') }}" 
               class="border rounded p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        <button type="submit" class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700 transition">Filter</button>
        @if(request('date'))
        <a href="{{ route('receptionist.sales') }}" class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-4 py-2 rounded hover:bg-gray-300 dark:hover:bg-gray-600 transition">Clear</a>
        @endif
    </form>

    @if($payments->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                    <th class="p-3 font-bold">Date/Time</th>
                    <th class="p-3 font-bold">Customer</th>
                    <th class="p-3 font-bold">Service</th>
                    <th class="p-3 font-bold text-right">Paid</th>
                    <th class="p-3 font-bold">Method</th>
                    <th class="p-3 font-bold text-center">Outcome</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                @php
                    $appt = $payment->appointment;
                    $status = $appt->status;
                    $reason = $appt->cancellation_reason;
                    
                    // Determine badge color
                    $badgeClass = 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300';
                    $badgeText = ucfirst($status);
                    
                    if ($status === 'completed') {
                        $badgeClass = 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300';
                        $badgeText = 'Completed';
                    } elseif ($status === 'cancelled' && $reason === 'customer_no_show') {
                        $badgeClass = 'bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-300';
                        $badgeText = 'No Show';
                    } elseif ($status === 'cancelled') {
                        $badgeClass = 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300';
                        $badgeText = 'Cancelled';
                    }
                @endphp
                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50">
                    <td class="p-3 dark:text-gray-300 whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($payment->paid_at)->format('M d, Y') }}<br>
                        <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($payment->paid_at)->format('g:i A') }}</span>
                    </td>
                    <td class="p-3 dark:text-gray-300 font-medium">
                        {{ $appt->customer->full_name ?? 'N/A' }}
                    </td>
                    <td class="p-3 dark:text-gray-300">
                        @foreach($appt->services ?? [] as $service)
                            <div class="mb-1 last:mb-0">
                                <span class="font-medium">{{ $service->name }}</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400 block">{{ $service->category->name ?? '' }}</span>
                            </div>
                        @endforeach
                    </td>
                    <td class="p-3 dark:text-gray-300 text-right font-bold">
                        ₱{{ number_format($payment->amount, 2) }}
                    </td>
                    <td class="p-3 dark:text-gray-300 capitalize whitespace-nowrap">
                        <span class="px-2 py-1 rounded text-xs bg-gray-100 dark:bg-gray-700 border border-gray-200 dark:border-gray-600">
                            {{ str_replace('_', ' ', $payment->payment_method) }}
                        </span>
                    </td>
                    <td class="p-3 text-center">
                        <span class="px-2 py-1 rounded text-xs font-bold {{ $badgeClass }}">
                            {{ $badgeText }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        {{ $payments->links() }}
    </div>
    @else
    <div class="text-center py-12 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
        <p class="text-gray-500 dark:text-gray-400">No sales records found.</p>
    </div>
    @endif
</div>
@endsection
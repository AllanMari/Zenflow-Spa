@extends('layouts.admin')

@section('title', 'Staff Schedules')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-teal-600 dark:text-teal-400">Staff Schedules</h1>
        
        <!-- Staff Selector -->
        <form class="flex gap-2">
            <select name="staff_id" onchange="this.form.submit()" class="border rounded p-2 dark:bg-gray-700 dark:border-gray-600">
                @foreach($staff as $s)
                    <option value="{{ $s->id }}" {{ $selectedStaff == $s->id ? 'selected' : '' }}>
                        {{ $s->first_name }} {{ $s->last_name }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    @php
        $currentStaff = $staff->firstWhere('id', $selectedStaff);
    @endphp

    <!-- Schedule Grid -->
    <div class="bg-white dark:bg-gray-800 rounded shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
            {{ $currentStaff?->first_name }} {{ $currentStaff?->last_name }}
        </h2>

        <form action="{{ route('admin.schedules.update', $selectedStaff) }}" method="POST">
            @csrf
            
            <div class="space-y-3">
                @foreach($days as $dayNum => $dayName)
                    @php
                        $schedule = $schedules[$dayNum] ?? null;
                        $isOff = $schedule['is_day_off'] ?? true;
                    @endphp
                    
                    <div class="flex items-center gap-4 p-3 border dark:border-gray-600 rounded hover:bg-gray-50 dark:hover:bg-gray-700">
                        <div class="w-24 font-medium text-gray-700 dark:text-gray-300">
                            {{ $dayName }}
                        </div>
                        
                        <!-- Day Off Toggle -->
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="schedules[{{ $dayNum }}][is_day_off]" value="1" 
                                   {{ $isOff ? 'checked' : '' }}
                                   onchange="toggleDay({{ $dayNum }})"
                                   class="w-4 h-4 rounded">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Day Off</span>
                        </label>
                        
                        <!-- Time Inputs -->
                        <div id="times-{{ $dayNum }}" class="flex items-center gap-2 {{ $isOff ? 'opacity-50 pointer-events-none' : '' }}">
                            <input type="hidden" name="schedules[{{ $dayNum }}][day_of_week]" value="{{ $dayNum }}">
                            
                            <input type="time" name="schedules[{{ $dayNum }}][start_time]" 
                                   value="{{ $schedule['start_time'] ?? '09:00' }}"
                                   class="border rounded p-1 dark:bg-gray-700 dark:border-gray-600 text-sm">
                            <span class="text-gray-500">to</span>
                            <input type="time" name="schedules[{{ $dayNum }}][end_time]" 
                                   value="{{ $schedule['end_time'] ?? '18:00' }}"
                                   class="border rounded p-1 dark:bg-gray-700 dark:border-gray-600 text-sm">
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex gap-3">
                <button type="submit" class="bg-teal-600 text-white px-6 py-2 rounded hover:bg-teal-700 font-medium">
                    Save Schedule
                </button>
                <a href="{{ route('admin-dashboard') }}" class="px-6 py-2 border rounded hover:bg-gray-100 dark:hover:bg-gray-700 dark:border-gray-600">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <!-- Legend -->
    <div class="mt-6 bg-teal-50 dark:bg-teal-900/20 p-4 rounded text-sm text-gray-600 dark:text-gray-400">
        <p><strong>Tip:</strong> Check "Day Off" for days the staff doesn't work. Uncheck to set working hours.</p>
        <p class="mt-1">Receptionist will only see staff as "available" on their working days with no conflicting appointments.</p>
    </div>

</div>

<script>
function toggleDay(dayNum) {
    const checkbox = document.querySelector(`input[name="schedules[${dayNum}][is_day_off]"]`);
    const timesDiv = document.getElementById(`times-${dayNum}`);
    
    if (checkbox.checked) {
        timesDiv.classList.add('opacity-50', 'pointer-events-none');
    } else {
        timesDiv.classList.remove('opacity-50', 'pointer-events-none');
    }
}
</script>
@endsection
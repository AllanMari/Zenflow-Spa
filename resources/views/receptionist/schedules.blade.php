@extends('layouts.receptionist')

@section('title', 'Staff Schedules')

@section('content')
<div class="max-w-4xl mx-auto">

    @if(!$canEdit)
        <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 p-4 rounded mb-6">
            <p class="text-yellow-800 dark:text-yellow-300 text-sm">
                ⚠️ View only mode. Contact admin to modify schedules.
            </p>
        </div>
    @endif

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-teal-600 dark:text-teal-400">Staff Schedules</h1>
        
        <form class="flex gap-2">
            <select name="staff_id" onchange="this.form.submit()" class="border rounded p-2 dark:bg-gray-700 dark:text-white dark:border-gray-600">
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

    <div class="bg-white dark:bg-gray-800 rounded shadow p-6">
        <h2 class="text-lg font-semibold mb-4 dark:text-gray-200">
            {{ $currentStaff?->first_name }} {{ $currentStaff?->last_name }}
        </h2>

        @if($canEdit)
            <form action="{{ route('receptionist.schedules.update', $selectedStaff) }}" method="POST">
                @csrf
        @endif

        <div class="space-y-2">
            @foreach($days as $dayNum => $dayName)
                @php
                    $schedule = $schedules[$dayNum] ?? null;
                    $isOff = $schedule['is_day_off'] ?? true;
                    $start = $schedule['start_time'] ?? '09:00';
                    $end = $schedule['end_time'] ?? '18:00';
                @endphp
                
                <div class="flex items-center justify-between p-3 border dark:border-gray-600 rounded {{ $isOff ? 'bg-gray-50 dark:bg-gray-700/50' : '' }}">
                    <div class="w-28 font-medium dark:text-gray-300">{{ $dayName }}</div>
                    
                    @if($canEdit)
                        <div class="flex items-center gap-3 flex-1">
                            <label class="flex items-center gap-1 text-sm cursor-pointer">
                                <input type="checkbox" name="schedules[{{ $dayNum }}][is_day_off]" value="1" 
                                       {{ $isOff ? 'checked' : '' }} onchange="toggleDay({{ $dayNum }})"
                                       class="rounded dark:bg-gray-700">
                                <span class="dark:text-gray-400">Off</span>
                            </label>
                            
                            <div id="times-{{ $dayNum }}" class="flex items-center gap-2 {{ $isOff ? 'hidden' : '' }}">
                                <input type="hidden" name="schedules[{{ $dayNum }}][day_of_week]" value="{{ $dayNum }}">
                                <input type="time" name="schedules[{{ $dayNum }}][start_time]" value="{{ substr($start, 0, 5) }}"
                                       class="border rounded p-1 text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <span class="text-gray-500">-</span>
                                <input type="time" name="schedules[{{ $dayNum }}][end_time]" value="{{ substr($end, 0, 5) }}"
                                       class="border rounded p-1 text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            </div>
                        </div>
                    @else
                        <div class="text-sm dark:text-gray-400">
                            @if($isOff)
                                <span class="text-gray-500">Day Off</span>
                            @else
                                <span class="font-medium">{{ substr($start, 0, 5) }} - {{ substr($end, 0, 5) }}</span>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        @if($canEdit)
            <div class="mt-4">
                <button type="submit" class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700 transition">
                    Save Changes
                </button>
            </div>
        </form>
        @endif
    </div>

</div>

@if($canEdit)
<script>
function toggleDay(dayNum) {
    const checkbox = document.querySelector(`input[name="schedules[${dayNum}][is_day_off]"]`);
    const times = document.getElementById(`times-${dayNum}`);
    if (times) times.classList.toggle('hidden', checkbox.checked);
}
</script>
@endif
@endsection
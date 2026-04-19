@extends('layouts.admin')

@section('title', 'Schedule Management')

@section('content')
<div class="max-w-6xl mx-auto">
    
    <h1 class="text-2xl font-bold text-teal-600 dark:text-teal-400 mb-6">Schedule Management</h1>

    <!-- Receptionist Permissions -->
    <div class="bg-white dark:bg-gray-800 rounded shadow p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4 dark:text-gray-200">Receptionist Permissions</h2>
        <p class="text-sm text-gray-500 mb-4">Toggle which receptionists can manage staff schedules</p>
        
        <div class="space-y-2">
            @forelse($receptionists as $rec)
            <div class="flex justify-between items-center p-3 border dark:border-gray-600 rounded">
                <div>
                    <span class="font-medium dark:text-gray-300">{{ $rec->first_name }} {{ $rec->last_name }}</span>
                    <span class="text-xs text-gray-500 ml-2">({{ $rec->username }})</span>
                </div>
                <form action="{{ route('admin.receptionist.toggle', $rec) }}" method="POST">
                    @csrf
                    <button type="submit" 
                            class="px-3 py-1 rounded text-sm font-bold transition
                            {{ $rec->can_manage_schedules 
                                ? 'bg-green-500 text-white hover:bg-green-600' 
                                : 'bg-gray-300 text-gray-700 hover:bg-gray-400' }}">
                        {{ $rec->can_manage_schedules ? 'CAN EDIT SCHEDULES' : 'VIEW ONLY' }}
                    </button>
                </form>
            </div>
            @empty
                <p class="text-gray-500">No receptionists found. Create users with receptionist role first.</p>
            @endforelse
        </div>
    </div>

    <!-- Staff Schedules (Weekly Grid) -->
    <div class="bg-white dark:bg-gray-800 rounded shadow p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4 dark:text-gray-200">Staff Weekly Schedules</h2>
        
        @foreach($staff as $s)
        @php
            $schedules = \App\Models\WorkSchedule::where('user_id', $s->id)->get()->keyBy('day_of_week');
            $days = [1=>'Mon',2=>'Tue',3=>'Wed',4=>'Thu',5=>'Fri',6=>'Sat',0=>'Sun'];
        @endphp
        
        <div class="mb-6 border-b dark:border-gray-600 pb-6 last:border-0">
            <h3 class="font-medium text-teal-600 dark:text-teal-400 mb-3">{{ $s->first_name }} {{ $s->last_name }}</h3>
            
            <form action="{{ route('admin.staff.schedule.update', $s) }}" method="POST">
                @csrf
                <div class="grid grid-cols-7 gap-2">
                    @foreach($days as $num => $name)
                        @php
                            $sch = $schedules[$num] ?? null;
                            $isOff = $sch['is_day_off'] ?? true;
                        @endphp
                        <div class="text-center p-2 border dark:border-gray-600 rounded {{ $isOff ? 'bg-gray-50 dark:bg-gray-700' : 'bg-teal-50 dark:bg-teal-900/20' }}">
                            <p class="text-xs font-medium mb-1 dark:text-gray-300">{{ $name }}</p>
                            
                            <input type="hidden" name="schedules[{{ $num }}][day_of_week]" value="{{ $num }}">
                            <!-- Hidden default for unchecked checkbox -->
                            <input type="hidden" name="schedules[{{ $num }}][is_day_off]" value="0">
                            
                            <label class="flex items-center justify-center gap-1 mb-1 cursor-pointer">
                                <input type="checkbox" name="schedules[{{ $num }}][is_day_off]" value="1" 
                                       {{ $isOff ? 'checked' : '' }} 
                                       onchange="toggleDay('{{ $s->id }}', {{ $num }})"
                                       class="rounded">
                                <span class="text-xs dark:text-gray-400">Off</span>
                            </label>
                            
                            <div id="times-{{ $s->id }}-{{ $num }}" class="{{ $isOff ? 'hidden' : '' }}">
                                <input type="time" name="schedules[{{ $num }}][start_time]" 
                                       value="{{ $sch['start_time'] ?? '09:00' }}"
                                       class="w-full text-xs border rounded dark:bg-gray-700 mb-1 p-1">
                                <input type="time" name="schedules[{{ $num }}][end_time]" 
                                       value="{{ $sch['end_time'] ?? '18:00' }}"
                                       class="w-full text-xs border rounded dark:bg-gray-700 p-1">
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="submit" class="mt-3 bg-teal-600 text-white px-4 py-1 rounded text-sm hover:bg-teal-700">
                    Save {{ $s->first_name }}'s Schedule
                </button>
            </form>
        </div>
        @endforeach
    </div>

</div>

<script>
function toggleDay(staffId, dayNum) {
    const checkbox = document.querySelector(`input[name="schedules[${dayNum}][is_day_off]"][onchange*="toggleDay('${staffId}'"]`);
    const timesDiv = document.getElementById(`times-${staffId}-${dayNum}`);
    if (checkbox && timesDiv) {
        timesDiv.classList.toggle('hidden', checkbox.checked);
    }
}
</script>

<!-- Date-Specific Exceptions -->
<div class="bg-white dark:bg-gray-800 rounded shadow p-6 mb-6">
    <h2 class="text-lg font-semibold mb-4 dark:text-gray-200">Date Exceptions</h2>
    <p class="text-sm text-gray-500 mb-4">Manage day-offs, holidays, and custom hours for specific dates</p>
    
    <form action="{{ route('admin.schedule.exception') }}" method="POST" class="flex gap-3 items-end mb-6">
        @csrf
        <div>
            <label class="block text-xs mb-1">Staff</label>
            <select name="user_id" class="border rounded p-2 dark:bg-gray-700">
                @foreach($staff as $s)
                    <option value="{{ $s->id }}">{{ $s->first_name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs mb-1">Date</label>
            <input type="date" name="exception_date" required class="border rounded p-2 dark:bg-gray-700">
        </div>
        <div>
            <label class="block text-xs mb-1">Type</label>
            <select name="type" id="exceptionType" onchange="toggleExceptionTimes()" class="border rounded p-2 dark:bg-gray-700">
                <option value="day_off">Day Off</option>
                <option value="holiday">Holiday</option>
                <option value="custom_hours">Custom Hours</option>
            </select>
        </div>
        <div id="exceptionTimes" class="hidden flex gap-2">
            <input type="time" name="start_time" value="09:00" class="border rounded p-2 dark:bg-gray-700">
            <input type="time" name="end_time" value="18:00" class="border rounded p-2 dark:bg-gray-700">
        </div>
        <div class="flex-1">
            <input type="text" name="reason" placeholder="Reason (optional)" class="w-full border rounded p-2 dark:bg-gray-700">
        </div>
        <button type="submit" class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700">Add</button>
    </form>

    <!-- List Existing Exceptions -->
    <div class="space-y-2 max-h-60 overflow-y-auto">
        @php
            $exceptions = \App\Models\ScheduleException::with('user')
                ->whereDate('exception_date', '>=', today())
                ->orderBy('exception_date')
                ->get();
        @endphp
        
        @forelse($exceptions as $ex)
        <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded text-sm">
            <div>
                <span class="font-medium">{{ $ex->user->first_name }}</span>
                <span class="text-gray-500">{{ $ex->exception_date->format('M d, Y') }}</span>
                <span class="px-2 py-0.5 rounded text-xs 
                    {{ $ex->type === 'day_off' ? 'bg-red-100 text-red-700' : 
                       ($ex->type === 'holiday' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700') }}">
                    {{ ucfirst(str_replace('_', ' ', $ex->type)) }}
                </span>
                @if($ex->reason)
                    <span class="text-gray-500">- {{ $ex->reason }}</span>
                @endif
            </div>
            <form action="{{ route('admin.schedule.exception.delete', $ex) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-500 hover:text-red-700 text-xs">Remove</button>
            </form>
        </div>
        @empty
            <p class="text-gray-500 text-sm">No upcoming exceptions</p>
        @endforelse
    </div>
</div>

<script>
function toggleExceptionTimes() {
    const type = document.getElementById('exceptionType').value;
    const times = document.getElementById('exceptionTimes');
    times.classList.toggle('hidden', type !== 'custom_hours');
}
</script>
@endsection
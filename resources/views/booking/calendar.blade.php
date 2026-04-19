<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - Select Time</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,400&family=Montserrat:wght@200;300;400&display=swap" rel="stylesheet">
    
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>

    <style>
        body { 
            font-family: 'Montserrat', sans-serif; 
            background-color: #f8faf9; 
        }
        .serif { font-family: 'Cormorant Garamond', serif; }
        
        /* Custom FullCalendar Styling */
        .fc { font-family: 'Montserrat', sans-serif; }
        .fc-button-primary {
            background-color: #7c9684 !important;
            border-color: #7c9684 !important;
        }
        .fc-button-primary:hover {
            background-color: #4a5d50 !important;
            border-color: #4a5d50 !important;
        }
        .fc-event {
            background-color: #7c9684 !important;
            border-color: #7c9684 !important;
            cursor: pointer;
            padding: 2px;
        }
        .fc-event:hover {
            background-color: #4a5d50 !important;
        }
        .fc-day-today { background-color: #f0f4f1 !important; }
        .fc-timegrid-slot { height: 50px !important; }

        /* Ensure Tailwind colors used in script are available if not in app.css */
        .bg-sage-600 { background-color: #7c9684; }
        .text-sage-800 { color: #4a5d50; }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-[#f8faf9]">
    
    <header class="bg-white/80 backdrop-blur-md border-b border-[#e1e9e3] sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-[#7c9684] rounded-full flex items-center justify-center text-white serif text-xl italic">A</div>
                    <h1 class="serif text-2xl text-[#4a5d50] italic">Spa Alexandria</h1>
                </div>
                
                <div class="flex items-center gap-4">
                    @if($staff)
                        <a href="{{ route('booking.staff', ['services' => request('services')]) }}" class="text-[#7c9684] hover:text-[#4a5d50] flex items-center gap-2 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Back to Staff
                        </a>
                    @else
                        <a href="{{ route('booking.services') }}" class="text-[#7c9684] hover:text-[#4a5d50] flex items-center gap-2 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Back to Services
                        </a>
                    @endif
                    <span class="text-sm text-gray-400">Step 3 of 3</span>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-6xl mx-auto w-full p-4 md:p-8">
        <div class="mb-8">
            <div class="flex items-center justify-between text-sm text-[#7c9684] mb-2">
                <span>Category</span><span>Services</span><span>Staff</span><span class="font-bold text-[#4a5d50]">Time</span>
            </div>
            <div class="h-2 bg-[#e1e9e3] rounded-full">
                <div class="h-2 bg-[#7c9684] rounded-full w-full"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-lg shadow-md p-6 border border-[#e1e9e3]">
                    <h3 class="serif text-2xl text-[#4a5d50] mb-4 border-b border-gray-100 pb-2">Booking Summary</h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-xs uppercase tracking-wider text-gray-500 mb-1">Selected Services</p>
                            <ul class="space-y-2">
                                @foreach($services as $service)
                                <li class="flex justify-between text-sm">
                                    <span class="text-[#4a5d50]">{{ $service->name }}</span>
                                    <span class="text-gray-600">{{ $service->duration_minutes }} min</span>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="border-t border-gray-100 pt-4">
                            <p class="text-xs uppercase tracking-wider text-gray-500 mb-1">Therapist</p>
                            <p class="text-[#4a5d50] font-medium">{{ $staff->first_name }} {{ $staff->last_name }}</p>
                        </div>
                        <div class="border-t border-gray-100 pt-4">
                            <div class="flex justify-between text-lg">
                                <span class="text-gray-600">Total Price</span>
                                <span class="font-bold text-[#4a5d50]">₱{{ number_format($services->sum('price'), 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="selectedTimeDisplay" class="bg-[#f0f4f1] rounded-lg p-6 hidden border-2 border-[#7c9684]">
                    <h4 class="font-semibold text-[#4a5d50] mb-2 flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Selected Time
                    </h4>
                    <p id="selectedDateTime" class="text-gray-700 mb-4 font-medium"></p>
                    
                    <form action="{{ route('booking.store') }}" method="POST" id="bookingForm" class="space-y-3">
                        @csrf
                        <input type="hidden" name="staff_id" value="{{ $staff->id }}">
                        @foreach($services as $service)
                            <input type="hidden" name="services[]" value="{{ $service->id }}">
                        @endforeach
                        <input type="hidden" name="appointment_date" id="appointmentDate">
                        <input type="hidden" name="start_time" id="startTime">
                        
                        @guest
                        <div class="space-y-3 border-t border-gray-200 pt-3">
                            <input type="text" name="guest_first_name" placeholder="First Name" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-[#7c9684]">
                            <input type="text" name="guest_last_name" placeholder="Last Name" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-[#7c9684]">
                            <input type="tel" name="guest_phone" placeholder="Phone Number" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-[#7c9684]">
                        </div>
                        @endguest
                        
                        <button type="submit" class="w-full bg-[#4a5d50] text-white py-3 rounded-lg hover:bg-[#3a4a40] transition font-medium shadow-md">
                            Confirm Booking Request
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2 bg-white rounded-lg shadow-md p-6 border border-[#e1e9e3]">
                <h3 class="serif text-2xl text-[#4a5d50] mb-4">Select Date & Time</h3>
                <div id="calendar"></div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const availableSlots = @json($availableSlots);
            const events = availableSlots.map(slot => ({
                title: slot.display,
                start: slot.date + 'T' + slot.start_time,
                end: slot.date + 'T' + slot.end_time,
                extendedProps: {
                    date: slot.date,
                    startTime: slot.start_time,
                    dayName: slot.day_name
                }
            }));

            const calendarEl = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridWeek',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'timeGridWeek,timeGridDay'
                },
                slotMinTime: '08:00:00',
                slotMaxTime: '20:00:00',
                allDaySlot: false,
                events: events,
                eventClick: function(info) {
                    const date = info.event.extendedProps.date;
                    const time = info.event.title;
                    
                    document.getElementById('selectedDateTime').textContent = 
                        info.event.extendedProps.dayName + ', ' + 
                        new Date(date).toLocaleDateString('en-US', {month: 'long', day: 'numeric', year: 'numeric'}) + 
                        ' at ' + time;
                    
                    document.getElementById('appointmentDate').value = date;
                    document.getElementById('startTime').value = info.event.extendedProps.startTime;
                    
                    const formDiv = document.getElementById('selectedTimeDisplay');
                    formDiv.classList.remove('hidden');
                    formDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });
            calendar.render();
        });
    </script>
</body>
</html>
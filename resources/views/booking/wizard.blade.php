<!DOCTYPE html>
<html lang="en" x-data="bookingSystem({{ $categoriesJson }})" x-init="init()">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

    <script>
        if (localStorage.getItem('darkMode') === 'enabled') {
            document.documentElement.classList.add('dark');
        }
        tailwind.config = { 
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        teal: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            200: '#99f6e4',
                            300: '#5eead4',
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                            950: '#042f2e',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
        
        .fc {
            background: white;
            max-width: 100%;
        }
        .fc-daygrid-day {
            cursor: pointer;
            transition: 0.2s ease;
        }
        .fc-daygrid-day:hover {
            transform: scale(1.02);
            background: #f0fdfa;
            border-radius: 8px;
            border: 2px solid #0d9488;
            color: #0d9488;
            font-weight: bold;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .fc-day-today {
            background: transparent !important;
        }
        .fc-day-selected {
            background: #0d9488 !important;
            color: white !important;
            border-radius: 12px;
        }
        
        .dark .fc {
            background: #1f2937;
            color: white;
        }
        .dark .fc-daygrid-day {
            background: #374151;
            border-color: #4b5563;
        }
        .dark .fc-daygrid-day:hover {
            background: #4b5563;
        }
        .dark .fc-day-today {
            background: #374151 !important;
            border-color: #0d9488;
            color: white;
            font-weight: bold;
            border-radius: 8px;
            box-shadow: 0 0 0 2px #0d9488;
            border: 2px solid #0d9488;
            padding: 4px;
            margin: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .header-bar {
            background: #0d9488;
        }
        .dark .header-bar {
            background: #115e59;
        }

        /* Phone input styling */
        .phone-input:invalid {
            border-color: #ef4444;
        }
        .phone-input:valid {
            border-color: #10b981;
        }
    </style>
</head>

<body class="bg-gray-100 dark:bg-gray-900 min-h-screen transition-colors duration-300" x-cloak>

    <!-- Header -->
    <header class="header-bar text-white shadow-lg sticky top-0 z-50">
        <div class="w-full px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <h1 class="text-2xl font-bold tracking-wide">Spa Alexandria</h1>
                
                <a href="{{ route('customer-dashboard') }}" class="text-sm hover:text-teal-200 transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to Dashboard
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        @if(session('success'))
        <div id="success-notification" 
            class="fixed top-5 right-5 z-[100] transform transition-all duration-700 ease-out translate-x-full opacity-0
                    bg-white text-gray-800 border-gray-200 
                    dark:bg-gray-900 dark:text-white dark:border-teal-900
                    p-4 rounded-lg shadow-2xl border-l-4 border-l-teal-500 flex items-center gap-3">
            
            <div class="bg-teal-100 dark:bg-teal-900/50 p-1 rounded-full">
                <svg class="w-5 h-5 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <span class="font-medium text-sm">{{ session('success') }}</span>
        </div>
        @endif

        <div class="max-w-6xl mx-auto">

            <h1 class="text-3xl font-bold text-teal-600 dark:text-teal-400 mb-8 text-center">Book Appointment</h1>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                <!-- LEFT COLUMN -->
                <div class="lg:col-span-7 space-y-6">

                    <!-- Services Selection -->
                    <div class="bg-white dark:bg-gray-800 rounded shadow p-6 transition-colors duration-300">
                        <h2 class="text-xl font-semibold text-teal-800 dark:text-teal-300 mb-4">Select Services</h2>

                        <select x-model="selectedCatId" class="w-full p-3 border rounded mb-4 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Select Category</option>
                            <template x-for="cat in categories">
                                <option :value="cat.id" x-text="cat.name"></option>
                            </template>
                        </select>

                        <template x-for="s in filteredServices" :key="s.id">
                            <label class="flex justify-between p-3 border rounded mb-2 cursor-pointer hover:bg-teal-50 dark:hover:bg-gray-700 transition dark:border-gray-600 dark:text-gray-200"
                                   :class="isSelected(s.id) ? 'bg-teal-50 dark:bg-gray-700 border-teal-500' : ''">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" :checked="isSelected(s.id)" @change="toggleService(s)" class="w-4 h-4 text-teal-600 rounded">
                                    <span x-text="s.name"></span>
                                </div>
                                <span class="font-semibold text-teal-600 dark:text-teal-400" x-text="'₱' + s.price"></span>
                            </label>
                        </template>
                    </div>

                    <!-- Customer Info & Calendar (show only when services selected) -->
                    <div x-show="selectedServices.length > 0" x-transition class="space-y-6">

                        <!-- Customer Info -->
                        <div class="bg-white dark:bg-gray-800 rounded shadow p-6 transition-colors duration-300">
                            <div class="flex items-center gap-2 mb-3">
                                <h2 class="text-xl font-semibold text-teal-800 dark:text-teal-300">Customer Info</h2>
                                <div class="relative group cursor-help">
                                    <span class="w-5 h-5 bg-gray-300 dark:bg-gray-600 rounded-full flex items-center justify-center text-xs font-bold text-gray-700 dark:text-gray-300">?</span>
                                    <div class="absolute hidden group-hover:block bg-black text-white text-xs p-3 rounded w-64 top-6 z-50">
                                        Needed so the receptionist can call you to confirm your booking.
                                    </div>
                                </div>
                            </div>

                            <input type="text" x-model="guest_name" class="w-full p-3 border rounded mb-3 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Name or Alias">

                            <div class="relative">
                                <input 
                                    type="tel" 
                                    x-model="guest_phone" 
                                    @input="formatPhone"
                                    maxlength="11"
                                    class="phone-input w-full p-3 border rounded dark:bg-gray-700 dark:border-gray-600 dark:text-white" 
                                    placeholder="09XXXXXXXXX"
                                    pattern="^(09|\+639)\d{9}$"
                                    title="Please enter a valid Philippine mobile number (e.g., 09123456789)"
                                >
                                <p class="text-xs mt-1" :class="phoneValid ? 'text-green-600' : 'text-red-500'" x-text="phoneMessage"></p>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Format: 09XXXXXXXXX (11 digits starting with 09)</p>
                        </div>

                        <!-- Calendar -->
                        <div class="bg-white dark:bg-gray-800 rounded shadow p-6 transition-colors duration-300">
                            <h2 class="text-xl font-semibold text-teal-800 dark:text-teal-300 mb-4">Select Date & Time</h2>
                            
                            <div id="calendar"></div>

                            <p class="text-sm mt-3 text-gray-600 dark:text-gray-400">
                                Selected Date: <span class="font-medium text-teal-600 dark:text-teal-400" x-text="appointment_date || 'None'"></span>
                            </p>

                            <!-- Time Slots -->
                            <div class="grid grid-cols-3 gap-3 mt-4" x-show="appointment_date">
                                <template x-for="slot in availableSlots.filter(s => s.date === appointment_date)" :key="slot.time">
                                    <button type="button" @click="setTime(slot.time)"
                                            :class="start_time === slot.time ? 'bg-teal-600 text-white shadow-lg' : 'bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200'"
                                            class="p-3 rounded font-bold text-sm hover:opacity-80 transition">
                                        <span x-text="slot.display"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                    </div>

                </div>

                <!-- RIGHT COLUMN - Summary -->
                <div class="lg:col-span-5">
                    <div class="bg-white dark:bg-gray-800 rounded shadow p-6 sticky top-6 transition-colors duration-300">
                        <h2 class="text-xl font-bold text-teal-800 dark:text-teal-300 mb-4">Booking Summary</h2>

                        <template x-for="s in selectedServices">
                            <div class="flex justify-between mb-2 text-gray-700 dark:text-gray-300">
                                <span x-text="s.name"></span>
                                <span class="font-medium" x-text="'₱' + s.price"></span>
                            </div>
                        </template>

                        <div class="border-t dark:border-gray-600 my-4 pt-4 space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <div>Date: <span class="font-medium text-gray-800 dark:text-gray-200" x-text="appointment_date || '-'"></span></div>
                            <div>Time: <span class="font-medium text-gray-800 dark:text-gray-200" x-text="start_time || '-'"></span></div>
                            <div>Name: <span class="font-medium text-gray-800 dark:text-gray-200" x-text="guest_name || '-'"></span></div>
                            <div>Phone: <span class="font-medium text-gray-800 dark:text-gray-200" x-text="guest_phone || '-'"></span></div>
                        </div>

                        <div class="text-2xl font-bold text-teal-600 dark:text-teal-400 mt-4 border-t dark:border-gray-600 pt-4">
                            Total: ₱<span x-text="totalPrice"></span>
                        </div>

                        <button type="button" @click="showConfirmation = true"
                                class="w-full mt-4 p-4 rounded text-white font-bold transition"
                                :class="(start_time && guest_name && phoneValid) ? 'bg-teal-600 hover:bg-teal-700' : 'bg-gray-400 cursor-not-allowed'"
                                :disabled="!(start_time && guest_name && phoneValid)">
                            Review & Confirm Booking
                        </button>
                    </div>
                </div>

            </div>

        </div>

    </main>

    <!-- Confirmation Modal -->
    <div x-show="showConfirmation" 
         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
         x-transition.opacity>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4 p-6" @click.away="showConfirmation = false">
            <h2 class="text-2xl font-bold text-teal-800 dark:text-teal-300 mb-4">Confirm Your Booking</h2>
            <p class="text-gray-600 dark:text-gray-400 mb-4">Please double-check your details before submitting:</p>
            
            <div class="space-y-3 mb-6">
                <div class="flex justify-between border-b dark:border-gray-600 pb-2">
                    <span class="text-gray-600 dark:text-gray-400">Services:</span>
                    <span class="font-medium text-gray-800 dark:text-gray-200 text-right" x-text="selectedServices.map(s => s.name).join(', ')"></span>
                </div>
                <div class="flex justify-between border-b dark:border-gray-600 pb-2">
                    <span class="text-gray-600 dark:text-gray-400">Date:</span>
                    <span class="font-medium text-gray-800 dark:text-gray-200" x-text="appointment_date"></span>
                </div>
                <div class="flex justify-between border-b dark:border-gray-600 pb-2">
                    <span class="text-gray-600 dark:text-gray-400">Time:</span>
                    <span class="font-medium text-gray-800 dark:text-gray-200" x-text="start_time"></span>
                </div>
                <div class="flex justify-between border-b dark:border-gray-600 pb-2">
                    <span class="text-gray-600 dark:text-gray-400">Name:</span>
                    <span class="font-medium text-gray-800 dark:text-gray-200" x-text="guest_name"></span>
                </div>
                <div class="flex justify-between border-b dark:border-gray-600 pb-2">
                    <span class="text-gray-600 dark:text-gray-400">Phone:</span>
                    <span class="font-medium text-teal-600 dark:text-teal-400" x-text="guest_phone"></span>
                </div>
                <div class="flex justify-between pt-2">
                    <span class="text-gray-600 dark:text-gray-400">Total:</span>
                    <span class="font-bold text-teal-600 dark:text-teal-400 text-xl">₱<span x-text="totalPrice"></span></span>
                </div>
            </div>

            <div class="flex gap-3">
                <button @click="showConfirmation = false" class="flex-1 py-3 border border-gray-300 dark:border-gray-600 rounded hover:bg-gray-100 dark:hover:bg-gray-700 transition text-gray-700 dark:text-gray-300">
                    Go Back
                </button>
                <form method="POST" action="{{ route('booking.store') }}" class="flex-1">
                    @csrf
                    <template x-for="s in selectedServices">
                        <input type="hidden" name="services[]" :value="s.id">
                    </template>
                    <input type="hidden" name="appointment_date" :value="appointment_date">
                    <input type="hidden" name="start_time" :value="start_time">
                    <input type="hidden" name="guest_first_name" :value="guest_name">
                    <input type="hidden" name="guest_phone" :value="guest_phone">
                    
                    <button type="submit" class="w-full py-3 bg-teal-600 text-white rounded hover:bg-teal-700 transition font-bold">
                        Confirm Booking
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function bookingSystem(cats) {
            return {
                categories: cats,
                selectedCatId: '',
                selectedServices: [],
                availableSlots: [],
                appointment_date: null,
                start_time: null,
                guest_name: '{{ auth()->user()?->first_name ?? '' }}',
                guest_phone: '',
                showConfirmation: false,
                phoneValid: false,
                phoneMessage: '',

                get filteredServices() {
                    let cat = this.categories.find(c => c.id == this.selectedCatId);
                    return cat ? cat.services : [];
                },

                isSelected(serviceId) {
                    return this.selectedServices.some(s => s.id === serviceId);
                },

                toggleService(service) {
                    let i = this.selectedServices.findIndex(s => s.id === service.id);
                    if (i > -1) this.selectedServices.splice(i, 1);
                    else this.selectedServices.push(service);

                    this.$nextTick(() => {
                        if (!this.calendar) this.initCalendar();
                    });
                },

                formatPhone() {
                    // Remove non-digits
                    this.guest_phone = this.guest_phone.replace(/\D/g, '');
                    
                    // Validate Philippine number
                    const regex = /^09\d{9}$/;
                    this.phoneValid = regex.test(this.guest_phone);
                    
                    if (this.guest_phone.length === 0) {
                        this.phoneMessage = '';
                    } else if (this.guest_phone.length < 11) {
                        this.phoneMessage = 'Need ' + (11 - this.guest_phone.length) + ' more digits';
                    } else if (this.phoneValid) {
                        this.phoneMessage = '✓ Valid Philippine number';
                    } else {
                        this.phoneMessage = 'Must start with 09 and be 11 digits';
                    }
                },

                setTime(time) {
                    this.start_time = time;
                },

                async init() {
                    const res = await fetch(`{{ route('booking.slots') }}`);
                    this.availableSlots = await res.json();
                },

                initCalendar() {
                    const today = new Date();
                    const format = d => {
                        const y = d.getFullYear();
                        const m = String(d.getMonth()+1).padStart(2,'0');
                        const day = String(d.getDate()).padStart(2,'0');
                        return `${y}-${m}-${day}`;
                    };

                    let days = [];
                    let temp = new Date(today);
                    while (days.length < 7) {
                        if (temp.getDay() !== 0 && temp.getDay() !== 6) {
                            days.push(format(temp));
                        }
                        temp.setDate(temp.getDate() + 1);
                    }

                    const el = document.getElementById('calendar');
                    this.calendar = new FullCalendar.Calendar(el, {
                        initialView: 'dayGridMonth',
                        height: 'auto',
                        validRange: { start: days[0], end: days[days.length - 1] },
                        dateClick: (info) => {
                            this.appointment_date = info.dateStr.split('T')[0];
                            this.start_time = null;
                            document.querySelectorAll('.fc-day-selected').forEach(e => e.classList.remove('fc-day-selected'));
                            const cell = document.querySelector(`[data-date="${this.appointment_date}"]`);
                            if (cell) cell.classList.add('fc-day-selected');
                        }
                    });
                    this.calendar.render();
                },

                get totalPrice() {
                    return this.selectedServices.reduce((a,b) => a + parseFloat(b.price), 0).toFixed(2);
                }
            }
        }

        // Notification animation
        window.addEventListener('load', function() {
            const notification = document.getElementById('success-notification');
            if (notification) {
                setTimeout(() => {
                    notification.classList.remove('translate-x-full', 'opacity-0');
                    notification.classList.add('translate-x-0', 'opacity-100');
                }, 100);
                setTimeout(() => {
                    notification.classList.remove('translate-x-0', 'opacity-100');
                    notification.classList.add('translate-x-full', 'opacity-0');
                    setTimeout(() => notification.remove(), 700);
                }, 3100);
            }
        });
    </script>

</body>
</html>
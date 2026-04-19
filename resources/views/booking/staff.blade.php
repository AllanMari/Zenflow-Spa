<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - Select Staff</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,400&family=Montserrat:wght@200;300;400&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #f8faf9; }
        .serif { font-family: 'Cormorant Garamond', serif; }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <header class="bg-sage-800 text-white p-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="serif text-2xl italic">Spa Alexandria</h1>
            <a href="{{ route('booking.services', ['category' => $services->first()->category_id]) }}" class="text-sm hover:underline">← Back</a>
        </div>
    </header>

    <div class="flex-1 max-w-4xl mx-auto w-full p-8">
        <div class="mb-8">
            <h2 class="serif text-4xl text-sage-800 mb-2">Select Staff</h2>
            <p class="text-sage-600">Choose your preferred therapist</p>
        </div>

        @if($availableStaff->isEmpty())
            <div class="bg-orange-50 border border-orange-200 rounded-lg p-6 text-center">
                <p class="text-orange-800">No staff available for all selected services.</p>
                <a href="{{ route('booking.categories') }}" class="text-orange-600 hover:underline mt-2 inline-block">Start Over</a>
            </div>
        @else
            <form action="{{ route('booking.calendar') }}" method="GET" id="staffForm">
                <input type="hidden" name="services" value="{{ json_encode($serviceIds) }}">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    @foreach($availableStaff as $staff)
                    <label class="relative bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition border-2 border-transparent hover:border-sage-300">
                        <input type="radio" name="staff_id" value="{{ $staff->id }}" required
                               class="absolute top-4 right-4 h-5 w-5 text-sage-600 focus:ring-sage-500"
                               onchange="document.getElementById('staffForm').submit()">
                        
                        <div class="flex items-center mb-4">
                            <div class="w-16 h-16 bg-sage-200 rounded-full flex items-center justify-center text-sage-700 text-xl font-bold mr-4">
                                {{ substr($staff->first_name, 0, 1) }}{{ substr($staff->last_name, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="font-semibold text-sage-800 text-lg">{{ $staff->first_name }} {{ $staff->last_name }}</h3>
                                <p class="text-sm text-sage-500">Specialist</p>
                            </div>
                        </div>

                        <div class="border-t border-sage-100 pt-4">
                            <p class="text-sm text-sage-500 mb-2">Can perform:</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($staff->services->whereIn('id', $serviceIds) as $service)
                                    <span class="text-xs bg-sage-100 text-sage-700 px-2 py-1 rounded">{{ $service->name }}</span>
                                @endforeach
                            </div>
                        </div>
                    </label>
                    @endforeach
                </div>

                <button type="submit" class="w-full bg-sage-800 text-white py-4 rounded-lg hover:bg-sage-600 transition font-medium">
                    Continue to Schedule
                </button>
            </form>
        @endif

        <!-- Summary -->
        <div class="mt-8 bg-sage-100 rounded-lg p-4">
            <h4 class="font-semibold text-sage-800 mb-2">Selected Services</h4>
            <ul class="text-sm text-sage-600 space-y-1">
                @foreach($services as $service)
                <li>{{ $service->name }} ({{ $service->duration_minutes }} min)</li>
                @endforeach
            </ul>
            <div class="mt-3 pt-3 border-t border-sage-200 flex justify-between font-medium text-sage-800">
                <span>Total: {{ $totalDuration }} min</span>
                <span>₱{{ number_format($services->sum('price'), 2) }}</span>
            </div>
        </div>
    </div>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sage: { 50: '#f8faf9', 100: '#f0f4f1', 200: '#e1e9e3', 600: '#7c9684', 800: '#4a5d50' },
                    }
                }
            }
        }
    </script>
</body>
</html>
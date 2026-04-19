<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - {{ $category->name }}</title>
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
            <div class="flex items-center gap-4">
                <a href="{{ route('booking.categories') }}" class="text-sm hover:underline">← Back to Categories</a>
                <a href="{{ route('login') }}" class="text-sm hover:underline">Login</a>
            </div>
        </div>
    </header>

    <div class="flex-1 max-w-4xl mx-auto w-full p-8">
        <div class="mb-8">
            <h2 class="serif text-4xl text-sage-800 mb-2">{{ $category->name }}</h2>
            <p class="text-sage-600">Select the services you want to book</p>
        </div>

        <form action="{{ route('booking.calendar') }}" method="GET" id="serviceForm">

        <!-- Hidden field to indicate "any staff" -->
        <input type="hidden" name="any_staff" value="1">
            <div class="space-y-4 mb-8">
                @foreach($services as $service)
                <label class="flex items-start p-6 bg-white rounded-lg shadow cursor-pointer hover:shadow-md transition border-2 border-transparent hover:border-sage-300">
                    <input type="checkbox" name="services[]" value="{{ $service->id }}" 
                           class="mt-1 h-5 w-5 text-sage-600 focus:ring-sage-500 border-gray-300 rounded service-checkbox"
                           data-duration="{{ $service->duration_minutes }}"
                           data-price="{{ $service->price }}">
                    <div class="ml-4 flex-1">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-semibold text-sage-800 text-lg">{{ $service->name }}</h3>
                                <p class="text-sm text-sage-500 mt-1">{{ $service->description }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-sage-800">₱{{ number_format($service->price, 2) }}</p>
                                <p class="text-sm text-sage-500">{{ $service->duration_minutes }} min</p>
                            </div>
                        </div>
                    </div>
                </label>
                @endforeach
            </div>

            <!-- Summary -->
            <div class="bg-sage-100 rounded-lg p-6 mb-6 sticky bottom-4">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-sage-600">Total Duration: <span id="totalDuration" class="font-bold text-sage-800">0</span> min</p>
                        <p class="text-sm text-sage-600">Total Price: <span id="totalPrice" class="font-bold text-sage-800">₱0.00</span></p>
                    </div>
                    <button type="submit" id="continueBtn" disabled 
                            class="bg-sage-800 text-white px-8 py-3 rounded opacity-50 cursor-not-allowed transition">
                        Continue
                    </button>
                </div>
            </div>
        </form>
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

        // Calculate totals
        const checkboxes = document.querySelectorAll('.service-checkbox');
        const durationEl = document.getElementById('totalDuration');
        const priceEl = document.getElementById('totalPrice');
        const continueBtn = document.getElementById('continueBtn');

        function updateTotals() {
            let duration = 0;
            let price = 0;
            let checked = 0;

            checkboxes.forEach(cb => {
                if (cb.checked) {
                    duration += parseInt(cb.dataset.duration);
                    price += parseFloat(cb.dataset.price);
                    checked++;
                }
            });

            durationEl.textContent = duration;
            priceEl.textContent = '₱' + price.toFixed(2);

            if (checked > 0) {
                continueBtn.disabled = false;
                continueBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            } else {
                continueBtn.disabled = true;
                continueBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
        }

        checkboxes.forEach(cb => cb.addEventListener('change', updateTotals));
    </script>
</body>
</html>
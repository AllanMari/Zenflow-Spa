<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentService;
use App\Models\Customer;
use App\Models\Service;
use App\Models\ServiceCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function wizard()
    {
        $categories = ServiceCategory::where('is_active', true)
            ->whereHas('services', fn($q) => $q->where('is_active', true))
            ->with(['services' => fn($q) => $q->where('is_active', true)])
            ->get();

        // Convert to JSON string for Alpine.js
        $categoriesJson = $categories->toJson();

        return view('booking.wizard', compact('categoriesJson'));
    }

    public function getSlots()
    {
        $slots = [];
        $tz = 'Asia/Manila';
        $now = Carbon::now($tz);

        for ($date = Carbon::today($tz); $date->lt(Carbon::today($tz)->addDays(7)); $date->addDay()) {

            $open = Carbon::parse($date->format('Y-m-d') . ' 10:00:00', $tz);
            $close = Carbon::parse($date->format('Y-m-d') . ' 20:00:00', $tz);

            while ($open->lte($close)) {
                if ($open->gt($now->copy()->addMinutes(30))) {
                    $slots[] = [
                        'date' => $date->format('Y-m-d'),
                        'time' => $open->format('H:i'),
                        'display' => $open->format('g:i A'),
                    ];
                }
                $open->addMinutes(30);
            }
        }

        return response()->json($slots);
    }

    public function store(Request $request)
    {
        $request->validate([
            'services' => 'required|array|min:1',
            'appointment_date' => 'required|date',
            'start_time' => 'required',
        ]);

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $customer = Customer::firstOrCreate(
            ['user_id' => $user->id],
            [
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'phone_number' => 'N/A',
                'customer_type' => 'regular',
            ]
        );

        $services = Service::whereIn('id', $request->services)->get();

        $startTime = Carbon::parse($request->appointment_date . ' ' . $request->start_time, 'Asia/Manila');
        $totalDuration = $services->sum('duration_minutes');
        $endTime = $startTime->copy()->addMinutes($totalDuration);

        $appointment = Appointment::create([
            'customer_id' => $customer->id,
            'user_id' => $user->id,
            'appointment_date' => $request->appointment_date,
            'start_time' => $startTime->format('H:i:s'),
            'end_time' => $endTime->format('H:i:s'),
            'status' => 'pending',
            'total_price' => $services->sum('price'),
            'created_by' => $user->id,
        ]);

        foreach ($services as $service) {
            AppointmentService::create([
                'appointment_id' => $appointment->id,
                'service_id' => $service->id,
                'price_at_booking' => $service->price,
            ]);
        }

        return redirect()->route('booking.confirmation', $appointment->id);
    }

    public function confirmation(Appointment $appointment)
    {
        $appointment->load('services', 'customer');
        return view('booking.confirmation', compact('appointment'));
    }
}
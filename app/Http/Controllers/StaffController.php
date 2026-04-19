<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    /**
     * Staff dashboard - shows MY appointments
     */
    public function index()
    {
        $userId = Auth::id();
        $today = today();

        $myToday = Appointment::with(['customer', 'services'])
            ->where('user_id', $userId)
            ->whereDate('appointment_date', $today)
            ->whereIn('status', ['confirmed'])
            ->orderBy('start_time')
            ->get();

        $myUpcoming = Appointment::with(['customer', 'services'])
            ->where('user_id', $userId)
            ->whereDate('appointment_date', '>', $today)
            ->whereIn('status', ['confirmed', 'pending'])
            ->orderBy('appointment_date')
            ->limit(10)
            ->get();

        return view('staff-dashboard', compact('myToday', 'myUpcoming'));
    }

    /**
     * View all my appointments
     */
    public function myAppointments(Request $request)
    {
        $query = Appointment::with(['customer', 'services'])
            ->where('user_id', Auth::id());

        if ($request->filled('date')) {
            $query->whereDate('appointment_date', $request->date);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')->paginate(20);

        return view('staff.appointments', compact('appointments'));
    }

    /**
     * Mark appointment as completed (staff finishes service)
     */
    public function completeAppointment(Appointment $appointment)
    {
        // Ensure this staff member owns this appointment
        if ($appointment->user_id !== Auth::id()) {
            abort(403, 'Not your appointment');
        }

        $appointment->update(['status' => 'completed']);

        return back()->with('success', 'Service completed.');
    }
}
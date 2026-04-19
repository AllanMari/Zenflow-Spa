<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\WorkSchedule;

class ReceptionistController extends Controller
{
    /**
     * Combined Dashboard + Pending List (replaces index() and pendingAppointments())
     */
    public function desk()
    {
        $today = Carbon::today();
        
        $stats = [
            'pending' => Appointment::where('status', 'pending')->count(),
            'today' => Appointment::whereDate('appointment_date', $today)
                ->whereIn('status', ['confirmed', 'completed'])
                ->count(),
            'sales' => Payment::whereDate('paid_at', $today)->sum('amount'),
        ];

        $pending = Appointment::with(['customer', 'services'])
            ->where('status', 'pending')
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->limit(20)
            ->get();

        return view('receptionist-dashboard', compact('stats', 'pending'));
    }

    /**
     * Combined Confirm/Cancel Page (replaces separate views)
     */
    public function booking(Appointment $appointment)
    {
        $appointment->load(['customer', 'services']);

        // Get available staff for this time slot
        $availableStaff = $this->getAvailableStaff(
            $appointment->appointment_date,
            $appointment->start_time,
            $appointment->end_time,
            $appointment->id
        );

        return view('receptionist.booking', compact('appointment', 'availableStaff'));
    }

    /**
     * Confirm + Payment (updated confirmAppointment)
     */
    public function confirm(Request $request, Appointment $appointment)
    {
        $request->validate([
            'staff_id' => 'required|exists:users,id',
            'notes' => 'nullable|string|max:500',
        ]);

        // Check staff still available
        $conflict = Appointment::where('user_id', $request->staff_id)
            ->where('appointment_date', $appointment->appointment_date)
            ->where('status', 'confirmed')
            ->where('id', '!=', $appointment->id)
            ->where(function($q) use ($appointment) {
                $q->whereBetween('start_time', [$appointment->start_time, $appointment->end_time])
                ->orWhereBetween('end_time', [$appointment->start_time, $appointment->end_time]);
            })->exists();

        if ($conflict) {
            return back()->with('error', 'Staff no longer available. Please select another.');
        }

        $appointment->update([
            'user_id' => $request->staff_id,
            'status' => 'confirmed',
            'confirmed_at' => now(),
            'confirmed_by' => Auth::id(),
            'notes' => $appointment->notes . ($request->notes ? "\n[Rec: " . $request->notes . "]" : ""),
        ]);

        // Only record payment if amount was provided (VIP / Spa Party upfront payment)
        if ($request->filled('amount') && $request->amount > 0) {
            $request->validate([
                'payment_method' => 'required|in:cash,card,gcash,paymaya,bank_transfer',
                'payment_type'   => 'required|in:full,deposit',
                'amount'         => 'numeric|min:0',
            ]);

            Payment::create([
                'appointment_id' => $appointment->id,
                'payment_method' => $request->payment_method,
                'amount' => $request->amount,
                'type' => $request->payment_type,
                'paid_at' => now(),
            ]);
        }

        return redirect()->route('receptionist.dashboard')->with('success', 'Booking confirmed!');
    }

    /**
     * Cancel with reason (updated cancelAppointment)
     */
    public function cancel(Request $request, Appointment $appointment)
    {
        $request->validate([
            'reason' => 'required|in:customer_no_show,customer_cancelled,staff_unavailable,other'
        ]);

        $reason = $request->reason === 'other' 
            ? $request->other_reason 
            : str_replace('_', ' ', $request->reason);

        $appointment->update([
            'status' => 'cancelled',
            'cancellation_reason' => $reason,
        ]);

        // Track customer cancellations if needed
        if ($request->reason === 'customer_no_show') {
                $existingPayment = Payment::where('appointment_id', $appointment->id)->first();
                
                if ($existingPayment && $existingPayment->amount > 0) {
                    Payment::create([
                        'appointment_id' => $appointment->id,
                        'payment_method' => $existingPayment->payment_method,
                        'amount' => -$existingPayment->amount, // negative = refund
                        'type' => 'full', // keeps your existing enum
                        'paid_at' => now(),
                    ]);
                }
        }

        return redirect()->route('receptionist.dashboard')->with('success', 'Cancelled: ' . $reason);
    }

    /**
     * Sales Log (new)
     */
    public function sales(Request $request)
    {
        $query = Payment::with([
            'appointment.customer', 
            'appointment.services.category'
        ]);

        if ($request->filled('date')) {
            $query->whereDate('paid_at', $request->date);
        }

        $payments = $query->orderBy('paid_at', 'desc')->paginate(20);
        $total = $payments->sum('amount');

        return view('receptionist.sales', compact('payments', 'total'));
    }

    /**
     * Mark complete (keep your existing method)
     */
    public function complete(Request $request, Appointment $appointment)
    {
        // If walk-in payment is being submitted now
        if ($request->filled('amount') && $request->amount > 0) {
            $request->validate([
                'payment_method' => 'required|in:cash,card,gcash,paymaya,bank_transfer',
                'payment_type'   => 'required|in:full,partial',
                'amount'         => 'numeric|min:0',
            ]);

            Payment::create([
                'appointment_id' => $appointment->id,
                'payment_method' => $request->payment_method,
                'amount' => $request->amount,
                'type' => $request->payment_type,
                'paid_at' => now(),
            ]);
        }

        // Optional balance check (if you have a remaining_balance accessor)
        $totalPaid = $appointment->payments()->sum('amount');
        if ($totalPaid < $appointment->total_price && !$request->has('force_complete')) {
            $balance = $appointment->total_price - $totalPaid;
            return back()->with('error', 'Customer still has a balance of ₱' . number_format($balance, 2));
        }

        $appointment->update(['status' => 'completed']);

        return back()->with('success', 'Appointment completed!');
    }

    /**
     * Helper: Get available staff
     */
    private function getAvailableStaff($date, $startTime, $endTime, $excludeAppointmentId = null)
    {
        $dayOfWeek = Carbon::parse($date)->dayOfWeek;

        return User::whereHas('roles', fn($q) => $q->where('name', 'staff'))
            ->get()
            ->filter(function($staff) use ($date, $dayOfWeek, $startTime, $endTime, $excludeAppointmentId) {
                
                // STEP 1: Check if there's a specific date exception
                $exception = ScheduleException::where('user_id', $staff->id)
                    ->whereDate('exception_date', $date)
                    ->first();

                if ($exception) {
                    if ($exception->type === 'day_off' || $exception->type === 'holiday') {
                        return false; // Staff is off this specific date
                    }
                    if ($exception->type === 'custom_hours') {
                        // Check if requested time fits within custom hours
                        if ($startTime < $exception->start_time || $endTime > $exception->end_time) {
                            return false;
                        }
                        // Custom hours pass, continue to check conflicts
                    }
                } else {
                    // STEP 2: No exception? Check base weekly schedule
                    $schedule = WorkSchedule::where('user_id', $staff->id)
                        ->where('day_of_week', $dayOfWeek)
                        ->where('is_day_off', false)
                        ->first();

                    if (!$schedule) return false;
                    
                    if ($startTime < $schedule->start_time || $endTime > $schedule->end_time) {
                        return false;
                    }
                }

                // STEP 3: Check for appointment conflicts
                $query = Appointment::where('user_id', $staff->id)
                    ->where('appointment_date', $date)
                    ->where('status', 'confirmed');

                if ($excludeAppointmentId) {
                    $query->where('id', '!=', $excludeAppointmentId);
                }

                $busy = $query->where(function($q) use ($startTime, $endTime) {
                    $q->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime])
                    ->orWhere(function($sq) use ($startTime, $endTime) {
                        $sq->where('start_time', '<=', $startTime)
                            ->where('end_time', '>=', $endTime);
                    });
                })->exists();

                return !$busy;
            })->values();
    }

    public function schedules(Request $request)
    {
        $staff = User::whereHas('roles', function($q) {
            $q->where('name', 'staff');
        })->get();

        $selectedStaff = $request->get('staff_id', $staff->first()?->id);
        
        $schedules = [];
        if ($selectedStaff) {
            $schedules = WorkSchedule::where('user_id', $selectedStaff)
                ->get()
                ->keyBy('day_of_week')
                ->toArray();
        }

        // Standard 0=Sunday to match PHP dayOfWeek
        $days = [
            0 => 'Sunday',
            1 => 'Monday', 
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday'
        ];

        // Use whatever permission check you actually have
        $canEdit = auth()->user()->can_manage_schedules ?? false;

        return view('receptionist.schedules', compact(
            'staff', 'selectedStaff', 'schedules', 'days', 'canEdit'
        ));
    }

    public function updateSchedule(Request $request, User $user)
    {
        if (!(auth()->user()->can_manage_schedules ?? false)) {
            abort(403, 'Not permitted');
        }

        foreach ($request->input('schedules', []) as $day => $data) {
            $isOff = !empty($data['is_day_off']);

            WorkSchedule::updateOrCreate(
                ['user_id' => $user->id, 'day_of_week' => $data['day_of_week']],
                [
                    'start_time' => $isOff ? null : ($data['start_time'] ?? null),
                    'end_time'   => $isOff ? null : ($data['end_time'] ?? null),
                    'is_day_off' => $isOff,
                ]
            );
        }

        return back()->with('success', 'Schedule updated successfully.');
    }
    
    public function pending()
    {
        $appointments = Appointment::where('status', 'pending')
            ->with(['customer', 'services'])
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->get();

        return view('receptionist.pending', compact('appointments'));
    }
}
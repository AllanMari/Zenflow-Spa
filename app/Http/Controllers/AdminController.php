<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Setting;

class AdminController extends Controller
{
    // Dashboard view
    public function dashboard()
    {
        return view('admin-dashboard');
    }




    // User list view
    public function index()
    {
        $users = User::with('roles')->get();
        return view('admin.users', compact('users'));
    }


    public function updateProfile(Request $request)
    {
    $user = auth()->user();

    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
    ]);

    $user->update([
        'first_name' => $request->first_name,
        'last_name' => $request->last_name,
    ]);

    return redirect()->back()->with('success', 'Profile updated successfully!');
    }




    // USER MANAGEMENT
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'first_name' => 'required',
            'last_name' => 'required',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,receptionist,staff',
        ]);

        $existingPerson = User::where('first_name', $request->first_name)
            ->where('last_name', $request->last_name)
            ->first();

        if ($existingPerson) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['first_name' => 'This person already has an account.']);
        }

        $user = User::create([
            'username' => $request->username,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'password' => Hash::make($request->password),
        ]);

        $role = Role::where('name', $request->role)->first();
        $user->roles()->attach($role);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully');
    }

    // Delete user
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Cannot delete yourself');
        }
        
        $user->roles()->detach();
        $user->delete();
        
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully');
    }
    public function update(Request $request, User $user)
    {
        $request->validate([
            'username'   => 'required|string|max:255|unique:users,username,' . $user->id,
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'role'       => 'required|in:admin,receptionist,staff',
        ]);

        // Update basic fields
        $user->update([
            'username'   => $request->username,
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
        ]);

        // Update role (detach old, attach new)
        $role = Role::where('name', $request->role)->first();
        $user->roles()->sync([$role->id]);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully');
    }







        // SERVICE MANAGEMENT
    public function servicesIndex()
    {
        $services = Service::with('category')
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();
        $categories = ServiceCategory::withCount('services')->get();
        $singleServices = Service::where('is_package', false)
            ->where('is_active', true)
            ->get();    
        return view('admin.services.index', compact('services', 'categories', 'singleServices'));
    }

    public function servicesStore(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:service_categories,id',
            'name' => 'required|string|max:255',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'description' => 'nullable|string',
            'is_package' => 'boolean',
            'included_services' => 'nullable|array',
            'included_services.*' => 'exists:services,id',
            'is_active' => 'boolean'
        ]);

        $validated['is_package'] = $request->boolean('is_package');
        $validated['is_active'] = $request->boolean('is_active', true);
        
        if (!$validated['is_package']) {
            $validated['included_services'] = null;
        }

        Service::create($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service created successfully.');
    }


    public function servicesUpdate(Request $request, Service $service)
    {
        if ($request->has('is_active') && count($request->all()) <= 3) {
            $service->update(['is_active' => $request->boolean('is_active')]);
            return back()->with('success', 'Status updated successfully.');
        }
        $validated = $request->validate([
            'category_id' => 'required|exists:service_categories,id',
            'name' => 'required|string|max:255',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'description' => 'nullable|string',
            'is_package' => 'boolean',
            'included_services' => 'nullable|array',
            'included_services.*' => 'exists:services,id',
            'is_active' => 'boolean'
        ]);

        $validated['is_package'] = $request->boolean('is_package');
        $validated['is_active'] = $request->boolean('is_active');

        if (empty($validated['discount_price'])) {
            $validated['discount_price'] = null;
        }
    
        unset($validated['discount_percent']);

        if (!$validated['is_package']) {
            $validated['included_services'] = null;
        }

        $service->update($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service updated successfully.');
    }

    public function servicesDestroy(Service $service)
    {
        $service->delete();
        
        return redirect()->route('admin.services.index')
            ->with('success', 'Service deactivated.');
    }

    // SERVICE CATEGORIES
    public function categoriesIndex()
    {
        $categories = ServiceCategory::withCount('services')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function categoriesStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:7'
        ]);

        ServiceCategory::create([
            'name' => $request->name,
            'color' => $request->color ?? '#7c9684'
        ]);

        return redirect()->back()->with('success', 'Category added.');
    }

    public function categoriesUpdate(Request $request, ServiceCategory $category)
    {
            $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'color' => 'sometimes|nullable|string|max:7',
                'is_active' => 'boolean'
            ]);

            // Update fields only if they are in the request
            if ($request->has('name')) $category->name = $request->name;
            if ($request->has('color')) $category->color = $request->color;
            if ($request->has('is_active')) $category->is_active = $request->boolean('is_active');

            $category->save();

            $message = $request->has('is_active') 
                ? ($category->is_active ? 'Category activated.' : 'Category deactivated.') 
                : 'Category updated.';

            return redirect()->back()->with('success', $message);
    }

    public function categoriesDestroy($id)
    {
        // Find the category by ID
        $category = ServiceCategory::findOrFail($id);

        if ($category->services()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete category. Please move or delete the services inside it first.');
        }
        $category->services()->delete(); 
        // Perform the deletion
        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully!');
    }

    /**
     * Show schedule management page with permission toggles
     */
    public function scheduleManagement()
    {
        // Get all receptionists
        $receptionists = User::whereHas('roles', fn($q) => $q->where('name', 'receptionist'))
            ->get(['id', 'first_name', 'last_name', 'can_manage_schedules']);
        
        // Get all staff for schedule editing
        $staff = User::whereHas('roles', fn($q) => $q->where('name', 'staff'))->get();
        
        return view('admin.schedule-management', compact('receptionists', 'staff'));
    }

    /**
     * Toggle specific receptionist permission
     */
    public function toggleReceptionistPermission(User $user)
    {
        // Ensure user is actually a receptionist
        if (!$user->roles()->where('name', 'receptionist')->exists()) {
            return back()->with('error', 'User is not a receptionist');
        }

        $newValue = !$user->can_manage_schedules;
        
        $user->update([
            'can_manage_schedules' => $newValue
        ]);
        
        $status = $newValue ? 'CAN EDIT' : 'VIEW ONLY';
        
        return back()->with('success', 
            $user->first_name . ' ' . $user->last_name . ' is now ' . $status
        );
    }

    /**
     * Update staff schedule (admin can always do this)
     */
    public function updateStaffSchedule(Request $request, User $user)
    {
        $request->validate([
            'schedules' => 'required|array',
        ]);

        foreach ($request->schedules as $schedule) {
            \App\Models\WorkSchedule::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'day_of_week' => $schedule['day_of_week'],
                ],
                [
                    'start_time' => $schedule['is_day_off'] ? null : $schedule['start_time'],
                    'end_time' => $schedule['is_day_off'] ? null : $schedule['end_time'],
                    'is_day_off' => $schedule['is_day_off'] ?? false,
                ]
            );
        }

        return back()->with('success', 'Schedule updated for ' . $user->first_name);
    }

    /**
     * View all staff schedules (Admin only)
     */
    public function schedules(Request $request)
    {
        $staff = User::whereHas('roles', fn($q) => $q->where('name', 'staff'))->get();
        
        $selectedStaff = $request->get('staff_id', $staff->first()?->id);
        
        $schedules = [];
        if ($selectedStaff) {
            $schedules = WorkSchedule::where('user_id', $selectedStaff)
                ->get()
                ->keyBy('day_of_week')
                ->toArray();
        }

        $days = [
            1 => 'Monday',
            2 => 'Tuesday', 
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
            0 => 'Sunday',
        ];

        return view('admin.schedules', compact('staff', 'selectedStaff', 'schedules', 'days'));
    }

    /**
     * Update staff schedule
     */
    public function updateSchedule(Request $request, User $user)
    {
        $request->validate([
            'schedules' => 'required|array',
        ]);

        foreach ($request->schedules as $schedule) {
            $isOff = isset($schedule['is_day_off']) && $schedule['is_day_off'] == '1';
            
            \App\Models\WorkSchedule::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'day_of_week' => $schedule['day_of_week'],
                ],
                [
                    'start_time' => $isOff ? null : $schedule['start_time'],
                    'end_time' => $isOff ? null : $schedule['end_time'],
                    'is_day_off' => $isOff,
                ]
            );
        }

        return back()->with('success', 'Schedule updated for ' . $user->first_name);
    }
    
    public function storeException(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'exception_date' => 'required|date',
            'type' => 'required|in:day_off,holiday,custom_hours',
            'start_time' => 'nullable|required_if:type,custom_hours|date_format:H:i',
            'end_time' => 'nullable|required_if:type,custom_hours|date_format:H:i|after:start_time',
            'reason' => 'nullable|string|max:255',
        ]);

        ScheduleException::updateOrCreate(
            [
                'user_id' => $request->user_id,
                'exception_date' => $request->exception_date,
            ],
            [
                'type' => $request->type,
                'start_time' => $request->type === 'custom_hours' ? $request->start_time : null,
                'end_time' => $request->type === 'custom_hours' ? $request->end_time : null,
                'reason' => $request->reason,
            ]
        );

        return back()->with('success', 'Exception added for ' . $request->exception_date);
    }

    /**
     * Delete an exception
     */
    public function deleteException(ScheduleException $exception)
    {
        $exception->delete();
        return back()->with('success', 'Exception removed');
    }
}






<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReceptionistController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

// Public routes
Route::middleware('web')->group(function () {
    // Public auth routes - NEED web middleware for CSRF/session
    Route::get('/', [LoginController::class, 'showLoginForm']);
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('customer.register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::middleware(['auth'])->group(function () {
    // Unified Wizard
    Route::get('/book', [BookingController::class, 'wizard'])->name('booking.wizard');
    
    // API Endpoints for AJAX
    Route::get('/api/booking/staff', [BookingController::class, 'getStaff'])->name('booking.staff');
    Route::get('/api/booking/slots', [BookingController::class, 'getSlots'])->name('booking.slots');
    
    // Final submission & confirmation
    Route::post('/book', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/book/confirmation/{appointment}', [BookingController::class, 'confirmation'])->name('booking.confirmation');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin-dashboard', [AdminController::class, 'dashboard'])->name('admin-dashboard');
});


Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    // User Management
    Route::get('/users', [AdminController::class, 'index'])->name('admin.users.index');
    Route::post('/users', [AdminController::class, 'store'])->name('admin.users.store');
    Route::put('/users/{user}', [AdminController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('admin.users.destroy');
    Route::put('/profile/update', [AdminController::class, 'updateProfile'])->name('admin.profile.update');

    // Services & Categories
    Route::get('/services', [AdminController::class, 'servicesIndex'])->name('admin.services.index');
    Route::post('/services', [AdminController::class, 'servicesStore'])->name('admin.services.store');
    Route::put('/services/{service}', [AdminController::class, 'servicesUpdate'])->name('admin.services.update');
    Route::delete('/services/{service}', [AdminController::class, 'servicesDestroy'])->name('admin.services.destroy');
    
    Route::get('/categories', [AdminController::class, 'categoriesIndex'])->name('admin.categories.index');
    Route::post('/categories', [AdminController::class, 'categoriesStore'])->name('admin.categories.store');
    Route::put('/categories/{category}', [AdminController::class, 'categoriesUpdate'])->name('admin.categories.update');
    Route::delete('/categories/{id}', [AdminController::class, 'categoriesDestroy'])->name('admin.categories.destroy');

    Route::get('/schedule-management', [AdminController::class, 'scheduleManagement'])->name('admin.schedule.management');
    Route::post('/receptionists/{user}/toggle-permission', [AdminController::class, 'toggleReceptionistPermission'])->name('admin.receptionist.toggle');
    Route::post('/staff/{user}/schedule', [AdminController::class, 'updateStaffSchedule'])->name('admin.staff.schedule.update');
    Route::post('/admin/schedule-exception', [AdminController::class, 'storeException'])->name('admin.schedule.exception');
    Route::delete('/admin/schedule-exception/{exception}', [AdminController::class, 'deleteException'])->name('admin.schedule.exception.delete');
});


// Staff Routes
Route::middleware(['auth', 'role:staff'])->group(function () {
    Route::get('/staff-dashboard', [StaffController::class, 'index'])->name('staff-dashboard');
});

Route::middleware(['auth', 'role:staff'])->prefix('staff')->group(function () {
    Route::get('/appointments', [StaffController::class, 'myAppointments'])->name('staff.appointments');
    Route::post('/appointments/{appointment}/complete', [StaffController::class, 'completeAppointment'])->name('staff.complete');
});

// Customer Routes
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/dashboard', [CustomerController::class, 'index'])->name('customer-dashboard');
});

Route::middleware(['auth', 'role:receptionist'])->get('/receptionist-dashboard', function () {
    return redirect('/receptionist/dashboard'); 
});
// Receptionist Routes
Route::middleware(['auth', 'role:receptionist'])->prefix('receptionist')->group(function () {

    // Main dashboard
    Route::get('/dashboard', [ReceptionistController::class, 'desk'])
    ->name('receptionist.dashboard');
    // Booking page
    Route::get('/booking/{appointment}', [ReceptionistController::class, 'booking'])
        ->name('receptionist.booking');

    // Actions
    Route::post('/booking/{appointment}/confirm', [ReceptionistController::class, 'confirm'])
        ->name('receptionist.confirm');

    Route::post('/booking/{appointment}/cancel', [ReceptionistController::class, 'cancel'])
        ->name('receptionist.cancel');

    Route::post('/appointments/{appointment}/complete', [ReceptionistController::class, 'complete'])
        ->name('receptionist.complete');

    // Sales
    Route::get('/sales', [ReceptionistController::class, 'sales'])
        ->name('receptionist.sales');

    // Schedules
    Route::get('/schedules', [ReceptionistController::class, 'schedules'])
        ->name('receptionist.schedules');

    Route::post('/schedules/{user}', [ReceptionistController::class, 'updateSchedule'])
        ->name('receptionist.schedules.update');

    Route::get('/pending', [ReceptionistController::class, 'pending'])->name('receptionist.pending');
});
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'first_name',
        'last_name',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    // ========== EXISTING ==========
    
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    public function hasRole($role)
    {
        return $this->roles()->where('name', $role)->exists();
    }

    // ========== ADD THESE NEW METHODS ==========

    // Customer profile (if this user is a customer)
    public function customerProfile()
    {
        return $this->hasOne(Customer::class, 'user_id');
    }

    // Services this staff can perform
    public function services()
    {
        return $this->belongsToMany(Service::class, 'service_staff', 'user_id', 'service_id');
    }

    // Work schedule (staff availability)
    public function workSchedules()
    {
        return $this->hasMany(WorkSchedule::class, 'user_id');
    }

    // Appointments assigned to this staff
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'user_id');
    }

    // Appointments created by this user (receptionist/admin)
    public function createdAppointments()
    {
        return $this->hasMany(Appointment::class, 'created_by');
    }

    // Helper: Check role type
    public function isAdmin()
    {
        return $this->hasRole('admin');
    }

    public function isReceptionist()
    {
        return $this->hasRole('receptionist');
    }

    public function isStaff()
    {
        return $this->hasRole('staff');
    }

    public function isCustomer()
    {
        return $this->hasRole('customer');
    }

    // Helper: Get full name
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

}
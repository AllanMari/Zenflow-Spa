<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'duration_minutes',
        'price',
        'description',
        'is_package',
        'requires_prepayment',
        'is_active'
    ];

    protected $casts = [
        'is_package' => 'boolean',
        'requires_prepayment' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];

    // Category
    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    // Staff who can perform this service (NEW - uses service_staff table)
    public function staff()
    {
        return $this->belongsToMany(User::class, 'service_staff', 'service_id', 'user_id');
    }

    // Appointments using this service
    public function appointments()
    {
        return $this->belongsToMany(Appointment::class, 'appointment_services')
                    ->withPivot('price_at_booking');
    }

    // Scope: Active services
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope: Single services (not packages)
    public function scopeSingle($query)
    {
        return $query->where('is_package', false);
    }

    // Check if service requires prepayment (for VIP/flagged customers)
    public function requiresPrepayment()
    {
        return $this->requires_prepayment;
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'driver_name',
        'driver_phone',
        'service_type',
        'current_mileage',
        'next_service_mileage',
        'next_service_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'next_service_date' => 'date',
    ];

    // Service belongs to a vehicle
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    // Service has one checklist
    public function checklist(): HasOne
    {
        return $this->hasOne(ServiceChecklist::class);
    }

    // Service has many parts
    public function parts(): HasMany
    {
        return $this->hasMany(Part::class);
    }

    // Service has many repairs
    public function repairs(): HasMany
    {
        return $this->hasMany(Repair::class);
    }

    // Service has many payments
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    // Auto-calculate total parts cost
    public function getTotalPartsAttribute(): float
    {
        return $this->parts->sum('total_price');
    }

    // Auto-calculate total labour cost
    public function getTotalLabourAttribute(): float
    {
        return $this->repairs->sum('labour_cost');
    }

    // Total bill = parts + labour
    public function getTotalCostAttribute(): float
    {
        return $this->total_parts + $this->total_labour;
    }

    // Total amount paid so far
    public function getTotalPaidAttribute(): float
    {
        return $this->payments->sum('amount');
    }

    // Remaining balance
    public function getBalanceAttribute(): float
    {
        return $this->total_cost - $this->total_paid;
    }

    // Payment status label
    public function getPaymentStatusAttribute(): string
    {
        if ($this->total_paid <= 0) return 'Unpaid';
        if ($this->total_paid >= $this->total_cost) return 'Paid';
        return 'Partial';
    }

    // Badge color for status
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'Pending'     => 'warning',
            'In Progress' => 'info',
            'Completed'   => 'success',
            'Cancelled'   => 'danger',
            default       => 'secondary',
        };
    }
}
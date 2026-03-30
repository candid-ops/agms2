<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'registration_number',
        'make',
        'model',
        'year',
        'color',
        'engine_number',
        'chassis_number',
        'fuel_type',
    ];

    // Vehicle belongs to a customer
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    // Vehicle has many services
    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    // Returns e.g. "2018 Toyota Corolla"
    public function getFullNameAttribute(): string
    {
        return "{$this->year} {$this->make} {$this->model}";
    }

    // Returns the most recent service
    public function getLatestServiceAttribute()
    {
        return $this->services()->latest()->first();
    }
}
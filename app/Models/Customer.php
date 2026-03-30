<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'id_number',
        'address',
    ];

    // One customer has many vehicles
    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }

    // One customer has many services through vehicles
    public function services(): HasManyThrough
    {
        return $this->hasManyThrough(Service::class, Vehicle::class);
    }

    // Returns initials e.g. "John Kamau" → "JK"
    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->name);
        return strtoupper(
            substr($words[0], 0, 1) . 
            (isset($words[1]) ? substr($words[1], 0, 1) : '')
        );
    }
}
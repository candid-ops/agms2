<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Repair extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'diagnosis',
        'repair_action',
        'labour_cost',
        'status',
        'technician',
    ];

    protected $casts = [
        'labour_cost' => 'decimal:2',
    ];

    // Repair belongs to a service
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    // Badge color for repair status
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'Pending'     => 'warning',
            'In Progress' => 'info',
            'Completed'   => 'success',
            default       => 'secondary',
        };
    }
}
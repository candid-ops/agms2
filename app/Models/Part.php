<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Part extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'part_name',
        'part_number',
        'quantity',
        'unit_price',
    ];

    protected $casts = [
        'unit_price'  => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    // Part belongs to a service
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceChecklist extends Model
{
    use HasFactory;

    protected $table = 'service_checklists';

    protected $fillable = [
        'service_id',
        'engine_oil', 'oil_filter', 'air_filter', 'fuel_filter',
        'brake_fluid', 'coolant', 'power_steering_fluid', 'transmission_fluid',
        'tyre_pressure', 'tyre_condition', 'brake_pads', 'brake_discs',
        'headlights', 'tail_lights', 'battery',
        'wiper_blades', 'horn', 'ac_system',
        'notes',
    ];

    protected $casts = [
        'engine_oil'           => 'boolean',
        'oil_filter'           => 'boolean',
        'air_filter'           => 'boolean',
        'fuel_filter'          => 'boolean',
        'brake_fluid'          => 'boolean',
        'coolant'              => 'boolean',
        'power_steering_fluid' => 'boolean',
        'transmission_fluid'   => 'boolean',
        'tyre_pressure'        => 'boolean',
        'tyre_condition'       => 'boolean',
        'brake_pads'           => 'boolean',
        'brake_discs'          => 'boolean',
        'headlights'           => 'boolean',
        'tail_lights'          => 'boolean',
        'battery'              => 'boolean',
        'wiper_blades'         => 'boolean',
        'horn'                 => 'boolean',
        'ac_system'            => 'boolean',
    ];

    // Checklist belongs to a service
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    // Groups all checklist items by category
    public static function checklistItems(): array
    {
        return [
            'Engine'             => ['engine_oil', 'oil_filter', 'air_filter', 'fuel_filter'],
            'Fluids'             => ['brake_fluid', 'coolant', 'power_steering_fluid', 'transmission_fluid'],
            'Tyres & Brakes'     => ['tyre_pressure', 'tyre_condition', 'brake_pads', 'brake_discs'],
            'Lights & Electrics' => ['headlights', 'tail_lights', 'battery'],
            'Body & Misc'        => ['wiper_blades', 'horn', 'ac_system'],
        ];
    }
}
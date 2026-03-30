<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')
                  ->constrained('services')
                  ->onDelete('cascade');
            // Engine
            $table->boolean('engine_oil')->default(false);
            $table->boolean('oil_filter')->default(false);
            $table->boolean('air_filter')->default(false);
            $table->boolean('fuel_filter')->default(false);
            // Fluids
            $table->boolean('brake_fluid')->default(false);
            $table->boolean('coolant')->default(false);
            $table->boolean('power_steering_fluid')->default(false);
            $table->boolean('transmission_fluid')->default(false);
            // Tyres & Brakes
            $table->boolean('tyre_pressure')->default(false);
            $table->boolean('tyre_condition')->default(false);
            $table->boolean('brake_pads')->default(false);
            $table->boolean('brake_discs')->default(false);
            // Lights & Electrics
            $table->boolean('headlights')->default(false);
            $table->boolean('tail_lights')->default(false);
            $table->boolean('battery')->default(false);
            // Body & Misc
            $table->boolean('wiper_blades')->default(false);
            $table->boolean('horn')->default(false);
            $table->boolean('ac_system')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_checklists');
    }
};
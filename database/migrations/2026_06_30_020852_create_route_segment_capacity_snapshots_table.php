<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('route_segment_capacity_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_schedule_segment_id')->constrained(indexName: 'route_schedule_segment_capacity_snapshot')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->index()->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedInteger('seat_capacity');
            $table->unsignedInteger('used_capacity')->default(0);

            $table->unsignedInteger('available_capacity')->storedAs('seat_capacity - used_capacity');
            $table->timestamps();

            $table->unique(['route_schedule_segment_id','vehicle_id'],'unique_route_schedule_segment_vehicle_capacity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('route_segment_capacity_snapshots');
    }
};

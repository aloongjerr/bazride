<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('route_schedule_stops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_schedule_segment_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->morphs('pointable'); //\App\Models\Location::class,\App\Models\Destination::class
            $table->unsignedInteger('sequence');
            $table->time('scheduled_time');
            $table->timestamps();

            $table->unique(['pointable_id', 'pointable_type', 'route_schedule_segment_id'], 'route_schedule_stops_pointable_route_schedule_segment_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('route_schedule_stops');
    }
};

<?php

use App\Enums\RouteScheduleSegmentEnum;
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
        Schema::create('route_schedule_segments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_schedule_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->enum('segment', RouteScheduleSegmentEnum::cases());
            $table->timestamps();

            $table->unique(['route_schedule_id', 'segment']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('route_schedule_segments');
    }
};

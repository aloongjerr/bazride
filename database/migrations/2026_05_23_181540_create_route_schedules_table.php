<?php

use App\Enums\RouteScheduleSessionEnum;
use App\Enums\RouteScheduleStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('route_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('provider_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->enum('session', RouteScheduleSessionEnum::cases());
            $table->enum('status', RouteScheduleStatusEnum::cases())->default(RouteScheduleStatusEnum::ACTIVE);
            $table->timestamps();

            $table->unique(['provider_id', 'session', 'vehicle_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('route_schedules');
    }
};

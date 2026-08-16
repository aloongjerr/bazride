<?php

use App\Enums\RouteStatusEnum;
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
        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('provider_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('location_id')->constrained('locations', 'id')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('destination_id')->constrained('destinations', 'id')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('one_way_fee_amount')->nullable();
            $table->unsignedInteger('round_trip_fee_amount')->nullable();
            $table->boolean('is_negotiable')->default(false);
            $table->text('negotiation_notes')->nullable();
            $table->text('remarks')->nullable();
            $table->enum('status', RouteStatusEnum::cases())->default(RouteStatusEnum::ACTIVE);
            $table->timestamps();

            $table->unique(['provider_id', 'location_id', 'destination_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};

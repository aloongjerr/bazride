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
        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('sort')->default(1);
            $table->string('name');
            $table->foreignId('fetch_area_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('destination_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('fee');
            $table->unsignedInteger('capacity');
            $table->time('pickup_time');
            $table->foreignId('provider_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('additional_instruction')->nullable();
            $table->timestamps();

            $table->unique(['fetch_area_id', 'destination_id', 'provider_id']);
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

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
        Schema::create('third_party_payers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->enum('type', \App\Enums\ThirdPartyPayerType::cases());
            $table->text('address');
            $table->unsignedInteger('postcode');
            $table->string('city');
            $table->enum('state', \App\Enums\MalaysiaStateEnum::cases());
            $table->string('phone')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('create_by_id')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('third_party_payers');
    }
};

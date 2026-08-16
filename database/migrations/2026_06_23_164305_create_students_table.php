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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guardian_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('photo')->nullable();
            $table->string('name');
            $table->enum('identity_type', \App\Enums\StudentIdentityTypeEnum::cases())->default(\App\Enums\StudentIdentityTypeEnum::IC);
            $table->string('identity_no', 50)->unique()->nullable();
            $table->enum('gender', \App\Enums\GenderEnum::cases());
            $table->enum('status', \App\Enums\StudentStatusEnum::cases())->default(\App\Enums\StudentStatusEnum::ACTIVE);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};

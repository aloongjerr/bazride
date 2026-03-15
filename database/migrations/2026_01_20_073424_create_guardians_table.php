<?php

use App\Enums\UserStatusEnum;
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
        Schema::create('guardians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->text('address');
            $table->unsignedInteger('postcode');
            $table->string('city');
            $table->enum('state', \App\Enums\MalaysiaStateEnum::cases());
            $table->string('phone');
            $table->foreignId('created_by')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->boolean('tnc_accepted')->default(false);
            $table->foreignId('legal_document_id')->constrained('legal_documents')->cascadeOnUpdate()->restrictOnDelete();
            $table->enum('status', UserStatusEnum::cases())->default(UserStatusEnum::ACTIVE);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guardians');
    }
};

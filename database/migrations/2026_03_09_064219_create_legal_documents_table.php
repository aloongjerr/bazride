<?php

use App\Enums\LegalDocumentEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('legal_documents', function (Blueprint $table) {
            $table->id();
            $table->enum('name', LegalDocumentEnum::cases());
            $table->text('content')->nullable();
            $table->dateTime('started_at');
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['name', 'started_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_documents');
    }
};

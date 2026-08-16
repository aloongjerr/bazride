<?php

use App\Enums\GuardianStatusEnum;
use App\Enums\MalaysiaStateEnum;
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
        Schema::table('guardians', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->text('address')->nullable()->change();
            $table->string('phone')->nullable()->change();
            $table->foreignId('legal_document_id')->nullable()->change();
            $table->enum('status', GuardianStatusEnum::cases())->default(GuardianStatusEnum::ACTIVE)->change();
            $table->json('pending_user')->nullable()->after('user_id');
            $table->after('status', function (Blueprint $table) {
                $table->dateTime('invited_at')->nullable();
                $table->dateTime('registered_at')->nullable();
            });
            $table->renameColumn('created_by', 'created_by_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guardians', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable(false)->change();
            $table->text('address')->nullable(false)->change();
            $table->string('phone')->nullable(false)->change();
            $table->foreignId('legal_document_id')->nullable(false)->change();
//            $table->enum('status', UserStatusEnum::cases())->default(UserStatusEnum::ACTIVE)->change();

            $table->renameColumn('created_by_id', 'created_by');

            $table->dropColumn('pending_user');
            $table->dropColumn('invited_at');
            $table->dropColumn('registered_at');
        });
    }
};

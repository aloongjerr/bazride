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
        Schema::table('routes', function (Blueprint $table) {
            $table->after('user_id', function (Blueprint $table) {
                $table->unsignedInteger('one_way_fee_amount')->nullable();
                $table->unsignedInteger('round_trip_fee_amount')->nullable();
                $table->boolean('is_negotiable')->default(false);
                $table->text('negotiation_notes')->nullable();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('routes', function (Blueprint $table) {
            $table->dropColumn('one_way_fee_amount');
            $table->dropColumn('round_trip_fee_amount');
            $table->dropColumn('is_negotiable');
            $table->dropColumn('negotiation_notes');
        });
    }
};

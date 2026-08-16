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
        Schema::create('route_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('passenger_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('provider_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->morphs('payable');
            $table->foreignId('route_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->enum('type', \App\Enums\RouteSubscriptionTypeEnum::cases());
            $table->foreignId('to_school_segment_id')->nullable()
                ->constrained('route_schedule_segments')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->foreignId('from_school_segment_id')->nullable()
                ->constrained('route_schedule_segments')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->unsignedInteger('fee_amount');
            $table->enum('initiated_by', \App\Enums\RouteSubscriptionInitiatorEnum::cases());
            $table->date('started_at')->nullable();
            $table->date('active_at')->nullable();
            $table->date('ended_at')->nullable();
            $table->foreignId('previous_subscription_id')->nullable()->constrained($table->getTable())
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->enum('status', \App\Enums\RouteSubscriptionStatusEnum::cases());
            $table->date('negotiation_requested_at')->nullable();
            $table->unsignedInteger('negotiation_fee_amount')->nullable();
            $table->enum('on_negotiation_rejected_status', array_keys(\App\Enums\RouteSubscriptionStatusEnum::getNegotiationRejectStatusOptions()))->nullable();
            $table->timestamps();

            $table->unique(['passenger_id', 'route_id', 'to_school_segment_id', 'from_school_segment_id', 'status', 'ended_at'],
            'unique_active_subscription');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('route_subscriptions');
    }
};

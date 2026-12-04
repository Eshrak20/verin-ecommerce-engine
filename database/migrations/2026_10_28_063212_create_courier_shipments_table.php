<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courier_shipments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('courier_provider_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('status', 30)->default('pending')->index();

            $table->string('consignment_id')->nullable()->index();
            $table->string('tracking_code')->nullable()->index();

            $table->string('provider_reference')->nullable();
            $table->string('idempotency_key', 100)->unique();

            $table->decimal('cod_amount', 12, 2)->default(0);
            $table->decimal('delivery_charge', 12, 2)->default(0);

            $table->json('provider_response')->nullable();

            $table->timestamp('booked_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('failed_at')->nullable();

            $table->text('failure_reason')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courier_shipments');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fraud_checks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('provider', 100);

            $table->string('status', 30)->default('pending')->index();

            $table->decimal('score', 5, 2)->nullable();

            // fraud_risk, delivery_success, or another documented metric.
            $table->string('score_type', 40)->nullable();

            $table->unsignedInteger('delivered_count')->nullable();
            $table->unsignedInteger('returned_count')->nullable();

            $table->boolean('requires_review')->default(false);

            $table->string('provider_reference')->nullable();
            $table->json('result')->nullable();

            $table->text('error_message')->nullable();

            $table->timestamp('checked_at')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fraud_checks');
    }
};
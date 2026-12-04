<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('automation_settings', function (Blueprint $table) {
            $table->id();

            // We will enforce one settings record in the service.
            $table->string('scope')->default('global')->unique();

            $table->string('mode', 20)->default('manual');

            $table->boolean('auto_fraud_check')->default(true);
            $table->boolean('auto_confirm_orders')->default(true);
            $table->boolean('auto_book_courier')->default(true);

            $table->unsignedTinyInteger('fraud_review_threshold')
                ->default(40);

            $table->foreignId('active_courier_provider_id')
                ->nullable()
                ->constrained('courier_providers')
                ->nullOnDelete();

            $table->foreignId('fallback_courier_provider_id')
                ->nullable()
                ->constrained('courier_providers')
                ->nullOnDelete();

            $table->boolean('auto_fallback_enabled')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('automation_settings');
    }
};
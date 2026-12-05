<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('automation_settings', function (Blueprint $table) {
            $table->foreignId('active_fraud_provider_id')
                ->nullable()
                ->after('auto_fraud_check')
                ->constrained('fraud_providers')
                ->nullOnDelete();
            $table->foreignId('fallback_fraud_provider_id')
                ->nullable()
                ->after('active_fraud_provider_id')
                ->constrained('fraud_providers')
                ->nullOnDelete();
            $table->boolean('auto_fraud_fallback_enabled')
                ->default(false)
                ->after('fallback_fraud_provider_id');
        });
    }

    public function down(): void
    {
        Schema::table('automation_settings', function (Blueprint $table) {
            $table->dropForeign(['active_fraud_provider_id']);
            $table->dropForeign(['fallback_fraud_provider_id']);
            $table->dropColumn([
                'active_fraud_provider_id',
                'fallback_fraud_provider_id',
                'auto_fraud_fallback_enabled',
            ]);
        });
    }
};

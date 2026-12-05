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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('fraud_check_mode', 20)
                ->default('manual')
                ->after('payment_status');
            $table->string('courier_booking_mode', 20)
                ->default('manual')
                ->after('fraud_check_mode');
            $table->timestamp('fraud_reviewed_at')->nullable()->after('courier_booking_mode');
            $table->foreignId('fraud_reviewed_by')
                ->nullable()
                ->after('fraud_reviewed_at')
                ->constrained('users')
                ->nullOnDelete();
            $table->text('cancellation_reason')->nullable()->after('admin_note');

            $table->index(['fraud_check_mode', 'created_at']);
            $table->index(['courier_booking_mode', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['fraud_reviewed_by']);
            $table->dropIndex(['fraud_check_mode', 'created_at']);
            $table->dropIndex(['courier_booking_mode', 'created_at']);
            $table->dropColumn([
                'fraud_check_mode',
                'courier_booking_mode',
                'fraud_reviewed_at',
                'fraud_reviewed_by',
                'cancellation_reason',
            ]);
        });
    }
};

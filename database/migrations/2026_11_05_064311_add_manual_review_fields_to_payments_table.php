<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->boolean('manual_review_required')
                ->default(false)
                ->after('status');

            $table->text('manual_review_reason')
                ->nullable()
                ->after('manual_review_required');

            $table->timestamp('manual_reviewed_at')
                ->nullable()
                ->after('manual_review_reason');

            $table->foreignId('manual_reviewed_by')
                ->nullable()
                ->after('manual_reviewed_at')
                ->constrained('users')
                ->nullOnDelete();

            $table->index(
                ['manual_review_required', 'status'],
                'payments_manual_review_status_index',
            );
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['manual_reviewed_by']);

            $table->dropIndex('payments_manual_review_status_index');

            $table->dropColumn([
                'manual_review_required',
                'manual_review_reason',
                'manual_reviewed_at',
                'manual_reviewed_by',
            ]);
        });
    }
};
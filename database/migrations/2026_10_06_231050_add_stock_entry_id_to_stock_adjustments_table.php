<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_adjustments', function (Blueprint $table) {
            $table->foreignId('stock_entry_id')
                ->nullable()
                ->after('id')
                ->constrained('stock_entries')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('stock_adjustments', function (Blueprint $table) {
            $table->dropForeign(['stock_entry_id']);
            $table->dropColumn('stock_entry_id');
        });
    }
};
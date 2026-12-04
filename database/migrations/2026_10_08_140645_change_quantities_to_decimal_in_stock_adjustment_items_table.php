<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_adjustment_items', function (Blueprint $table) {
            $table->decimal('system_quantity', 15, 3)
                ->unsigned()
                ->change();

            $table->decimal('actual_quantity', 15, 3)
                ->unsigned()
                ->change();

            $table->decimal('difference', 15, 3)
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('stock_adjustment_items', function (Blueprint $table) {
            $table->unsignedInteger('system_quantity')
                ->change();

            $table->unsignedInteger('actual_quantity')
                ->change();

            $table->integer('difference')
                ->change();
        });
    }
};
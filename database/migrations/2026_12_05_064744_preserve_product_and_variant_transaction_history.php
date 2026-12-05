<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', fn (Blueprint $table) => $table->softDeletes());
        Schema::table('variants', fn (Blueprint $table) => $table->softDeletes());

        Schema::table('order_items', function (Blueprint $table): void {
            $table->dropForeign(['product_id']);
            $table->dropForeign(['variant_id']);
            $table->foreign('product_id')->references('id')->on('products')->restrictOnDelete();
            $table->foreign('variant_id')->references('id')->on('variants')->restrictOnDelete();
        });

        foreach (['inventories', 'inventory_reservations'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropForeign(['variant_id']);
                $table->foreign('variant_id')->references('id')->on('variants')->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach (['inventories', 'inventory_reservations'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropForeign(['variant_id']);
                $table->foreign('variant_id')->references('id')->on('variants')->cascadeOnDelete();
            });
        }

        Schema::table('order_items', function (Blueprint $table): void {
            $table->dropForeign(['product_id']);
            $table->dropForeign(['variant_id']);
            $table->foreign('product_id')->references('id')->on('products')->nullOnDelete();
            $table->foreign('variant_id')->references('id')->on('variants')->nullOnDelete();
        });

        Schema::table('variants', fn (Blueprint $table) => $table->dropSoftDeletes());
        Schema::table('products', fn (Blueprint $table) => $table->dropSoftDeletes());
    }
};

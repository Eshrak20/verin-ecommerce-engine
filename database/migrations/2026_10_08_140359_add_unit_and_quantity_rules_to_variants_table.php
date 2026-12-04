<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('variants', function (Blueprint $table) {
            $table->foreignId('unit_id')
                ->nullable()
                ->after('product_id')
                ->constrained('units')
                ->nullOnDelete();

            $table->decimal('minimum_sale_quantity', 15, 3)
                ->default(1)
                ->after('sale_price');

            $table->decimal('sale_quantity_increment', 15, 3)
                ->default(1)
                ->after('minimum_sale_quantity');
        });
    }

    public function down(): void
    {
        Schema::table('variants', function (Blueprint $table) {
            $table->dropForeign(['unit_id']);
            $table->dropColumn([
                'unit_id',
                'minimum_sale_quantity',
                'sale_quantity_increment',
            ]);
        });
    }
};
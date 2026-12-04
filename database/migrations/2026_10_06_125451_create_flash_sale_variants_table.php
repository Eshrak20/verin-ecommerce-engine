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
        Schema::create('flash_sale_variants', function (Blueprint $table) {
            $table->id();

            $table->foreignId('flash_sale_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('variant_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->decimal('sale_price', 15, 2);

            $table->unsignedInteger('quantity_limit')->nullable();
            $table->unsignedInteger('sold_quantity')->default(0);

            $table->timestamps();

            $table->unique([
                'flash_sale_id',
                'variant_id',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flash_sale_variants');
    }
};

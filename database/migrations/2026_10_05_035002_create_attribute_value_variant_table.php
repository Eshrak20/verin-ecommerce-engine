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
        Schema::create('attribute_value_variant', function (Blueprint $table) {
            $table->foreignId('variant_id')->constrained()->cascadeOnDelete();

            $table->foreignId('attribute_value_id')->constrained()->cascadeOnDelete();
            $table->primary(['variant_id', 'attribute_value_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attribute_value_variant');
    }
};

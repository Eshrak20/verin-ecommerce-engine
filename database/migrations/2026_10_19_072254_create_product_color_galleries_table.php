<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{


    public function up(): void
    {
        Schema::create('product_color_galleries', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('attribute_value_id')
                ->constrained('attribute_values')
                ->cascadeOnDelete();

            $table->json('images')->nullable();

            $table->timestamps();

            $table->unique(
                ['product_id', 'attribute_value_id'],
                'product_color_gallery_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_color_galleries');
    }
};

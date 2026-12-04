<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('variant_id')
                ->unique()
                ->constrained('variants')
                ->cascadeOnDelete();

            $table->decimal('on_hand', 15, 3)
                ->unsigned()
                ->default(0);

            $table->decimal('reserved', 15, 3)
                ->unsigned()
                ->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
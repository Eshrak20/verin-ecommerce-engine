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
        Schema::create('footer_subcategories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('footer_id')->constrained('footers')->cascadeOnDelete();

            $table->foreignId('footer_category_id')->constrained('footer_categories')->restrictOnDelete();

            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('footer_subcategories');
    }
};

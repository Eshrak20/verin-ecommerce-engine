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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->nullable();
            $table->text('short_description')->nullable();
            $table->text('copyright_text')->nullable();
            $table->json('addresses')->nullable();
            $table->json('phones')->nullable();
            $table->json('emails')->nullable();
            $table->json('social_links')->nullable();
            $table->json('download_options')->nullable();
            $table->json('logos')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courier_providers', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('code', 50)->unique();

            $table->boolean('is_enabled')->default(false);
            $table->boolean('is_available')->default(true);

            // Provider credentials/configuration must be encrypted.
            $table->text('credentials')->nullable();
            $table->json('settings')->nullable();

            $table->string('connection_status', 30)
                ->default('unknown');

            $table->timestamp('last_checked_at')->nullable();
            $table->text('last_error')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courier_providers');
    }
};
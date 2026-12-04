<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('integration_settings', function (Blueprint $table) {
            $table->id();

            $table->string('key', 100)->unique();

            // Secrets are encrypted by the Eloquent model cast.
            $table->text('credentials')->nullable();

            // Non-secret provider options.
            $table->json('settings')->nullable();

            $table->boolean('is_enabled')->default(false);

            $table->string('connection_status', 30)
                ->default('unknown');

            $table->timestamp('last_checked_at')->nullable();
            $table->text('last_error')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('integration_settings');
    }
};
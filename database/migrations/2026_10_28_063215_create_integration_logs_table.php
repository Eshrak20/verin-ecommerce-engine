<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('integration_logs', function (Blueprint $table) {
            $table->id();

            $table->string('provider', 100);
            $table->string('operation', 100);

            $table->string('status', 30)->index();

            $table->string('reference_type', 100)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();

            $table->unsignedSmallInteger('http_status')->nullable();
            $table->unsignedSmallInteger('attempt_number')->default(1);

            $table->json('request_metadata')->nullable();
            $table->json('response_metadata')->nullable();

            $table->text('error_message')->nullable();

            $table->timestamps();

            $table->index(['provider', 'operation', 'created_at']);
            $table->index(['reference_type', 'reference_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('integration_logs');
    }
};
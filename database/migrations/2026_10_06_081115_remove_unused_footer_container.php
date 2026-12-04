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
        Schema::table('footer_subcategories', function (Blueprint $table) {
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->dropForeign(['footer_id']);
            }

            $table->dropColumn('footer_id');
        });

        Schema::dropIfExists('footers');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('footers', function (Blueprint $table) {
            $table->id();
            $table->text('short_description')->nullable();
            $table->text('copyright_text')->nullable();
            $table->timestamps();
        });

        Schema::table('footer_subcategories', function (Blueprint $table) {
            $table->foreignId('footer_id')
                ->nullable()
                ->after('id')
                ->constrained('footers')
                ->nullOnDelete();
        });
    }
};

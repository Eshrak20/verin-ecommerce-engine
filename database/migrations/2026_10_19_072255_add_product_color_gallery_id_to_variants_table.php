<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('variants', function (Blueprint $table) {
            $table->foreignId('product_color_gallery_id')
                ->nullable()
                ->after('product_id')
                ->constrained('product_color_galleries')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('variants', function (Blueprint $table) {
            $table->dropForeign(['product_color_gallery_id']);
            $table->dropColumn('product_color_gallery_id');
        });
    }
};

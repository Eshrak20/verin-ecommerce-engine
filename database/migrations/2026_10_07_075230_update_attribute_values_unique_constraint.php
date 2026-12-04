<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attribute_values', function (Blueprint $table) {
            // Separate index required by the foreign key.
            $table->index(
                'attribute_id',
                'attribute_values_attribute_id_index'
            );
        });

        Schema::table('attribute_values', function (Blueprint $table) {
            // Remove old unique constraint.
            $table->dropUnique(
                'attribute_values_attribute_id_value_unique'
            );

            // Same value is allowed with different units.
            $table->unique(
                ['attribute_id', 'value', 'unit_id'],
                'attribute_values_attribute_id_value_unit_id_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('attribute_values', function (Blueprint $table) {
            $table->dropUnique(
                'attribute_values_attribute_id_value_unit_id_unique'
            );

            $table->unique(
                ['attribute_id', 'value'],
                'attribute_values_attribute_id_value_unique'
            );

            $table->dropIndex(
                'attribute_values_attribute_id_index'
            );
        });
    }
};
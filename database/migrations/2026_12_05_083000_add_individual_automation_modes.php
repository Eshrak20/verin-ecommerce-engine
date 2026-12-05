<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('automation_settings', function (Blueprint $table) {
            $table->string('fraud_mode', 20)->default('manual')->after('mode');
            $table->string('courier_mode', 20)->default('manual')->after('fraud_mode');
        });

        DB::table('automation_settings')->update([
            'fraud_mode' => DB::raw("CASE WHEN mode = 'automatic' AND auto_fraud_check = 1 THEN 'automatic' ELSE 'manual' END"),
            'courier_mode' => DB::raw("CASE WHEN mode = 'automatic' AND auto_book_courier = 1 THEN 'automatic' ELSE 'manual' END"),
        ]);
    }

    public function down(): void
    {
        Schema::table('automation_settings', function (Blueprint $table) {
            $table->dropColumn(['fraud_mode', 'courier_mode']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->foreignId('coupon_id')->nullable()->after('id')->constrained('coupons')->nullOnDelete();
            $table->string('coupon_code', 64)->nullable();
            // Existing discount_amount should hold the final coupon discount if that is its current meaning.
            // Keep a separate snapshot field if discount_amount is already used for another discount type.
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('coupon_id');
            $table->dropColumn('coupon_code');
        });
    }
};

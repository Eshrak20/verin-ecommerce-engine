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
        Schema::table('automation_settings', function (Blueprint $table): void {
            $table->boolean('auto_customer_order_confirmation_email')->default(true)->after('auto_confirm_orders');
            $table->boolean('auto_admin_order_request_email')->default(true)->after('auto_customer_order_confirmation_email');
            $table->boolean('auto_admin_order_confirmation_email')->default(true)->after('auto_admin_order_request_email');
            $table->json('admin_order_notification_roles')->nullable()->after('auto_admin_order_confirmation_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('automation_settings', function (Blueprint $table): void {
            $table->dropColumn([
                'auto_customer_order_confirmation_email',
                'auto_admin_order_request_email',
                'auto_admin_order_confirmation_email',
                'admin_order_notification_roles',
            ]);
        });
    }
};

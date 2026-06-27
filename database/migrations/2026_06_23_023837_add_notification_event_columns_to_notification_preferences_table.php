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
        Schema::table('notification_preferences', function (Blueprint $table) {
            $table->boolean('whatsapp_enabled')->default(false)->after('sms_enabled');
            $table->boolean('quotation_sent')->default(true)->after('whatsapp_enabled');
            $table->boolean('reservation_confirmed')->default(true)->after('quotation_sent');
            $table->boolean('payment_received')->default(true)->after('reservation_confirmed');
            $table->boolean('payment_overdue')->default(true)->after('payment_received');
            $table->boolean('site_visit_scheduled')->default(true)->after('payment_overdue');
            $table->boolean('contract_signed')->default(true)->after('site_visit_scheduled');
            $table->boolean('installment_reminder')->default(true)->after('contract_signed');
        });
    }

    public function down(): void
    {
        Schema::table('notification_preferences', function (Blueprint $table) {
            $table->dropColumn([
                'whatsapp_enabled', 'quotation_sent', 'reservation_confirmed',
                'payment_received', 'payment_overdue', 'site_visit_scheduled',
                'contract_signed', 'installment_reminder',
            ]);
        });
    }
};

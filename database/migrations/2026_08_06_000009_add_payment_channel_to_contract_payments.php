<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contract_payments', function (Blueprint $table) {
            $table->foreignId('payment_channel_id')->nullable()->after('payment_method')->constrained('payment_channels')->nullOnDelete();
            $table->foreignId('bank_account_id')->nullable()->after('payment_channel_id')->constrained('bank_accounts')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('contract_payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('payment_channel_id');
            $table->dropConstrainedForeignId('bank_account_id');
        });
    }
};

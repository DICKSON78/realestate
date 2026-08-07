<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->foreignId('payment_channel_id')->nullable()->after('amount')->constrained('payment_channels')->nullOnDelete();
            $table->foreignId('bank_account_id')->nullable()->after('payment_channel_id')->constrained('bank_accounts')->nullOnDelete();
            $table->string('reference_number')->nullable()->after('bank_account_id');
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('payment_channel_id');
            $table->dropConstrainedForeignId('bank_account_id');
            $table->dropColumn('reference_number');
        });
    }
};

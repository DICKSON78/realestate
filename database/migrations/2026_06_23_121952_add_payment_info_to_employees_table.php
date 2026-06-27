<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('tin')->nullable()->after('salary');
            $table->string('nssf_number')->nullable()->after('tin');
            $table->string('nhif_number')->nullable()->after('nssf_number');
            $table->string('bank_name')->nullable()->after('nhif_number');
            $table->string('bank_account_name')->nullable()->after('bank_name');
            $table->string('bank_account_number')->nullable()->after('bank_account_name');
            $table->string('bank_branch')->nullable()->after('bank_account_number');
            $table->decimal('housing_allowance', 12, 2)->default(0)->after('bank_branch');
            $table->decimal('transport_allowance', 12, 2)->default(0)->after('housing_allowance');
            $table->decimal('medical_allowance', 12, 2)->default(0)->after('transport_allowance');
            $table->decimal('meal_allowance', 12, 2)->default(0)->after('medical_allowance');
            $table->decimal('other_allowances', 12, 2)->default(0)->after('meal_allowance');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'tin', 'nssf_number', 'nhif_number',
                'bank_name', 'bank_account_name', 'bank_account_number', 'bank_branch',
                'housing_allowance', 'transport_allowance', 'medical_allowance',
                'meal_allowance', 'other_allowances',
            ]);
        });
    }
};

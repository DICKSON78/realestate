<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->decimal('housing_allowance', 12, 2)->default(0)->after('basic_salary');
            $table->decimal('transport_allowance', 12, 2)->default(0)->after('housing_allowance');
            $table->decimal('medical_allowance', 12, 2)->default(0)->after('transport_allowance');
            $table->decimal('meal_allowance', 12, 2)->default(0)->after('medical_allowance');
            $table->decimal('other_allowances', 12, 2)->default(0)->after('meal_allowance');
            $table->decimal('gross_pay', 12, 2)->default(0)->after('other_allowances');
            $table->decimal('nssf_employee', 12, 2)->default(0)->after('gross_pay');
            $table->decimal('nssf_employer', 12, 2)->default(0)->after('nssf_employee');
            $table->decimal('nhif', 12, 2)->default(0)->after('nssf_employer');
            $table->decimal('paye_tax', 12, 2)->default(0)->after('nhif');
            $table->decimal('other_deductions', 12, 2)->default(0)->after('paye_tax');
            $table->decimal('total_deductions', 12, 2)->default(0)->after('other_deductions');
            $table->decimal('net_pay', 12, 2)->default(0)->after('total_deductions');
            $table->string('payment_method')->nullable()->after('status');
            $table->string('payment_reference')->nullable()->after('payment_method');
        });

        DB::statement('UPDATE payrolls SET gross_pay = basic_salary + allowances, total_deductions = deductions, net_pay = net_salary');
    }

    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropColumn([
                'housing_allowance', 'transport_allowance', 'medical_allowance',
                'meal_allowance', 'other_allowances', 'gross_pay',
                'nssf_employee', 'nssf_employer', 'nhif', 'paye_tax',
                'other_deductions', 'total_deductions', 'net_pay',
                'payment_method', 'payment_reference',
            ]);
        });
    }
};

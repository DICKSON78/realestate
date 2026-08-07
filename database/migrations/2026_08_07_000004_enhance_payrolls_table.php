<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->decimal('overtime_hours', 8, 2)->default(0)->after('meal_allowance');
            $table->decimal('overtime_rate', 12, 2)->default(0)->after('overtime_hours');
            $table->decimal('overtime_pay', 12, 2)->default(0)->after('overtime_rate');
            $table->decimal('bonus', 12, 2)->default(0)->after('overtime_pay');
            $table->decimal('commission', 12, 2)->default(0)->after('bonus');
            $table->decimal('salary_advance', 12, 2)->default(0)->after('commission');
            $table->decimal('loan_deduction', 12, 2)->default(0)->after('salary_advance');
            $table->decimal('wht_tax', 12, 2)->default(0)->after('paye_tax');
            $table->decimal('sdl', 12, 2)->default(0)->after('nssf_employer');
            $table->decimal('wcf', 12, 2)->default(0)->after('sdl');
            $table->decimal('employer_cost', 12, 2)->default(0)->after('total_deductions');
            $table->string('payslip_number')->nullable()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropColumn([
                'overtime_hours', 'overtime_rate', 'overtime_pay',
                'bonus', 'commission', 'salary_advance', 'loan_deduction',
                'wht_tax', 'sdl', 'wcf', 'employer_cost', 'payslip_number',
            ]);
        });
    }
};

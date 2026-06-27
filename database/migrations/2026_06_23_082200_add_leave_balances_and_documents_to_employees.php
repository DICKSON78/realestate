<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->integer('annual_leave_days')->default(28)->after('salary');
            $table->integer('sick_leave_days')->default(14)->after('annual_leave_days');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['annual_leave_days', 'sick_leave_days']);
        });
    }
};

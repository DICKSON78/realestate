<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('role')->default('sales_officer')->after('email');
            $table->string('phone')->nullable()->after('role');
            $table->string('nida_number')->nullable()->unique()->after('phone');
            $table->string('passport_number')->nullable()->after('nida_number');
            $table->text('address')->nullable()->after('passport_number');
            $table->string('avatar')->nullable()->after('address');
            $table->boolean('is_active')->default(true)->after('avatar');
            $table->timestamp('phone_verified_at')->nullable()->after('is_active');
            $table->boolean('two_factor_enabled')->default(false)->after('phone_verified_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
            $table->dropColumn([
                'branch_id', 'role', 'phone', 'nida_number', 'passport_number',
                'address', 'avatar', 'is_active', 'phone_verified_at', 'two_factor_enabled',
            ]);
        });
    }
};

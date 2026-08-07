<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
        });

        DB::table('users')
            ->whereNotNull('branch_id')
            ->get(['id', 'branch_id'])
            ->each(function ($user) {
                DB::table('activities')
                    ->where('user_id', $user->id)
                    ->whereNull('branch_id')
                    ->update(['branch_id' => $user->branch_id]);
            });
    }

    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropConstrainedForeignId('branch_id');
        });
    }
};

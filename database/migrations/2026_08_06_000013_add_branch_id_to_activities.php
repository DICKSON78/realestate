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

        DB::table('activities')
            ->leftJoin('users', 'users.id', '=', 'activities.user_id')
            ->whereNull('activities.branch_id')
            ->whereNotNull('users.branch_id')
            ->update(['activities.branch_id' => DB::raw('users.branch_id')]);
    }

    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropConstrainedForeignId('branch_id');
        });
    }
};

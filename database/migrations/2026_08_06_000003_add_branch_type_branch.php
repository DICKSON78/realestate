<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE branches MODIFY `type` ENUM('head_office', 'regional', 'district', 'site_office', 'branch') NOT NULL DEFAULT 'branch'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE branches MODIFY `type` ENUM('head_office', 'regional', 'district', 'site_office') NOT NULL DEFAULT 'regional'");
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->decimal('price_per_sqm', 15, 2)->nullable()->after('price');
            $table->boolean('is_gift')->default(false)->after('price_per_sqm');
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn(['price_per_sqm', 'is_gift']);
        });
    }
};

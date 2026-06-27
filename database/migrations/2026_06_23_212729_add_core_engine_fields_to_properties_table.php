<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->json('boundary_coordinates')->nullable()->after('longitude');
            $table->timestamp('sold_at')->nullable()->after('status');
            $table->decimal('sold_price', 15, 2)->nullable()->after('sold_at');
            $table->foreignId('sold_to_client_id')->nullable()->after('sold_price')->constrained('clients')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn(['boundary_coordinates', 'sold_at', 'sold_price', 'sold_to_client_id']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contract_property', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained()->cascadeOnDelete();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->decimal('area_sqm', 12, 2)->nullable();
            $table->decimal('price_per_sqm', 15, 2)->nullable();
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->boolean('is_gift')->default(false);
            $table->timestamps();

            $table->unique(['contract_id', 'property_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contract_property');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('route_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_route_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->string('ticket_number')->unique();
            $table->string('status')->default('confirmed');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['visit_route_id', 'client_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('route_bookings');
    }
};

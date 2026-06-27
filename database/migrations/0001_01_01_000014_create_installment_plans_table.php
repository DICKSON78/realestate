<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('installment_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained()->cascadeOnDelete();
            $table->decimal('down_payment', 15, 2)->default(0);
            $table->integer('number_of_installments');
            $table->decimal('installment_amount', 15, 2);
            $table->enum('frequency', ['monthly', 'quarterly', 'semi_annually', 'annually'])->default('monthly');
            $table->date('start_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('installment_plans');
    }
};
